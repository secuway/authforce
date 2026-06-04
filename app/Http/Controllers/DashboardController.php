<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\PasswordSet;
use App\Models\PasswordComplexityRule;
use App\Services\DeterministicPasswordGenerator;
use Exception;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard',
            [
                'complexities' => PasswordComplexityRule::where('is_active', true)->get(),
                'sets' => PasswordSet::where('is_active', true)->get(),
            ]
        );
    }

    /**
     * @throws ConnectionException
     * @throws Exception
     */
    public function passwords($zipCode, $houseNumber, $addition = '', $set = null): View
    {
        $generator = new DeterministicPasswordGenerator(config('app.cert_path'), config('app.cert_password'));

        if ($set !== null) {
            $defaultSet = PasswordSet::find($set)->first();
        } else {
            $defaultSet = PasswordSet::where('is_default', true)->first();
        }

        $rules = json_decode($defaultSet->list_structure);

        if ($rules === null) {
            $rules = [];
        }

        $zipCode = str_replace(' ', '', $zipCode);
        $houseNumber = str_replace(' ', '', $houseNumber);
        $addition = str_replace(' ', '', $addition);

        $addition = ($addition === 'false') ? '' : $addition;

        $address = Address::where('zip_code', $zipCode)
            ->where('house_number', $houseNumber)
            ->where('addition', $addition)
            ->first();

        foreach ($rules as $key => $rule) {

            if($rule->type === 'complexity') {

                $complexity = PasswordComplexityRule::where('id', $rule->id)->first();

                $genkey = ($address && $address->rev_code) ? $address->rev_code.':'.$complexity->genkey : $complexity->genkey;

                $password = $generator->generate($zipCode, $houseNumber, $addition, $genkey, $complexity->length, $complexity->minimal_special ?? false);

                $updateRule = PasswordComplexityRule::find($rule->id);

                $updateRule->update([
                    'is_deletable' => false,
                    'last_used' => now(),
                    'times_used' => $updateRule->times_used + 1
                ]);

                $updateRule->save();

                $rules[$key]->password = $password;

            }

        }

        $requestUrl = 'https://gratispostcodeapi.nl/api/v1/lookup/' . $zipCode . '/' . $houseNumber . $addition;

        $response = Http::withOptions(['verify' => false])->get($requestUrl);
        $foundAddress = $zipCode . ' ' . $houseNumber . $addition;

        if ($address) {
            $address->usage += 1;
        } else {
            $address = new Address();
            $address->zip_code = $zipCode;
            $address->house_number = $houseNumber;
            $address->addition = $addition;
            $address->usage = 1;
        }
        $address->save();


        if ($response->successful()) {
            $data = $response->json();
            $foundAddress = $zipCode . ' ' . $data['street'] . ' ' . $data['number'] . $addition . ', ' . $data['city'];

            $address->street = $data['street'];
            $address->city = $data['city'];
            $address->state = $data['state'] ?? null;
            $address->save();

        }

        return view('passwords',
            [
                'zipCode' => $zipCode,
                'houseNumber' => $houseNumber,
                'addition' => $addition,
                'set' => $set,
                'rules' => $rules,
                'foundAddress' => $foundAddress
            ]
        );
    }

}
