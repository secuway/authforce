<?php

namespace App\Http\Controllers;

use App\Models\PasswordComplexityRule;
use App\Services\DeterministicPasswordGenerator;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Requests\GeneratePasswordRequest;

class GenerateController extends Controller
{
    /**
     * @throws Exception
     */
    public function generate(GeneratePasswordRequest $request): JsonResponse
    {
        if (!$request->validated()) {
            return response()->json([
                'error' => 'Invalid input'
            ], 400);
        }

        $generator = new DeterministicPasswordGenerator(config('app.cert_path'), config('app.cert_password'));

        try {

            $complexity = PasswordComplexityRule::where('id', $request->ruleId)->first();
            $password = $generator->generate($request->field, $request->ruleId, '', $complexity->genkey, $complexity->length, $complexity->minimal_special ?? false);

            $rule = PasswordComplexityRule::find($request->ruleId);

            $rule->update([
                'is_deletable' => false,
                'last_used' => now(),
                'times_used' => $rule->times_used + 1
            ]);

            $rule->save();

            return response()->json([
                'password' => $password
            ]);

        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
