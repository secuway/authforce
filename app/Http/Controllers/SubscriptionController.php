<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubscriptionRequest;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function store(StoreSubscriptionRequest $request, $company): RedirectResponse
    {
        $company = Company::findOrFail($company);

        $company->subscriptions()->create($request->validated());

        return redirect()->route('admin.companies.show', $company)->with('success', 'Abonnement aangemaakt');
    }

    public function destroy(Request $request, $company): RedirectResponse
    {
        $company = Company::findOrFail($company);
        $subscriptionId = $request->get('subscription_id');

        $subscription = $company->subscriptions()->findOrFail($subscriptionId);

        $subscription->delete();

        return redirect()->route('admin.companies.show', $company)->with('success', 'Abonnement verwijderd');
    }

    public function stop(Request $request, $company): RedirectResponse
    {
        $company = Company::findOrFail($company);
        $subscriptionId = $request->get('subscription_id');

        $subscription = $company->subscriptions()->findOrFail($subscriptionId);

        $subscription->end_date = $request->get('end_date', now());
        $subscription->save();

        return redirect()->route('admin.companies.show', $company)->with('success', 'Abonnement gestopt');
    }

}
