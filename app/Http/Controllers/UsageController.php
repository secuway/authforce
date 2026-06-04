<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Usage;
use App\Models\Subscription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Jobs\SyncUsageData;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\Process\PhpExecutableFinder;
use Symfony\Component\Process\Process;

class UsageController extends Controller
{
    public function index(): View
    {
        return view('usage.index', [
            'usages' => Usage::all()->sortBy('company_id')
        ]);
    }

    public function refresh(): StreamedResponse
    {
        return response()->stream(function () {
            $phpBinary = (new PhpExecutableFinder())->find();
            $process = new Process([$phpBinary, 'artisan', 'app:usage-sync']);

            $process->setTimeout(0);
            $process->setIdleTimeout(0);
            $process->start();

            while ($process->isRunning()) {
                echo $process->getIncrementalOutput();
                ob_flush();
                flush();
                usleep(100000);
            }
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'Connection' => 'keep-alive',
        ]);
    }

    public function getUsage(): JsonResponse
    {
        return response()->json(Usage::all());
    }

    public function getCompanies(): JsonResponse
    {
        return response()->json(Company::all()->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)->values());
    }

    public function getCompanyUsage($companyIds, $month = null, $year = null): JsonResponse
    {
        $companies = Company::whereIn('id', explode(',', $companyIds))->get();

        if ($companies->count() === 0) {
            return response()->json(['error' => 'Company not found'], 404);
        }

        $responseData = [];

        foreach ($companies as $company) {

            $usage = Usage::where('company_id', $company->id)->with('company');

            if ($month) {
                $usage = $usage->where('month', $month);
            }

            if ($year) {
                $usage = $usage->where('year', $year);
            }

            $data = $usage->get()->toArray();

            $responseData[] = [
                'company' => $company->name,
                'usage' => $data
            ];

        }

        return response()->json($responseData);

    }

    public function storeSubscription(Request $request): JsonResponse
    {
        $data = $request->all();

        //First day of the current year
        $startOfYear = date('Y-01-01');
        //Last day of the current year
        $endOfYear = date('Y-12-31');

        $newSubscription = new Subscription([
            'company_id' => $data['company_id'],
            'description' => $data['description'],
            'vendor' => $data['vendor'],
            'start_date' => $startOfYear,
            'end_date' => $endOfYear,
            'quantity' => $data['quantity'],
            'price' => $data['price'],
        ]);

        if ($newSubscription->save()) {
            return response()->json($newSubscription);
        }

        return response()->json(['error' => 'Subscription not saved'], 500);
    }

    public function syncUsage(Request $request): JsonResponse
    {
        set_time_limit(0);

        $currentMonth = date('m');
        $currentYear = date('Y');

        $month = $request->input('month', $currentMonth);
        $year = $request->input('year', $currentYear);

        SyncUsageData::dispatch($month, $year);

        return response()->json([
            'message' => 'De gegevens synchronisatie is gestart.',
        ]);

    }

}
