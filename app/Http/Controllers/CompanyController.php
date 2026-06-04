<?php

namespace App\Http\Controllers;

use App\Http\Requests\DestroyCompanyRequest;
use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use App\Models\Company;
use App\Services\GravityZone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Session\Store;
use Illuminate\View\View;
use Ramsey\Uuid\Uuid;

class CompanyController extends Controller
{
    public function index(): View
    {
        return view('admin.companies.index', [
            'companies' => Company::all()->sortBy('name', SORT_NATURAL|SORT_FLAG_CASE),
        ]);
    }

    public function show(Request $request): View
    {
        $company = Company::find($request->route('company'));

        if ($company->also_id !== null) {

        }

        if ($company->bitdefender_id !== null) {
            $gv = new GravityZone();

        }

        if ($company->datto_id !== null) {

        }


        return view('admin.companies.show', [
            'company' => Company::find($request->route('company')),
        ]);
    }

    public function create(): View
    {
        return view('admin.companies.create');
    }

    public function store(StoreCompanyRequest $request): RedirectResponse
    {
        $company = Company::create($request->validated());
        $company->save();

        return redirect()->route('admin.companies.show', ['company' => $company->id])->with('success', 'Bedrijf succesvol aangemaakt!');
    }

    public function update(UpdateCompanyRequest $request): RedirectResponse
    {
        $company = Company::find($request->route('company'));
        $company->update($request->validated());

        return redirect()->route('admin.companies.show', ['company' => $company->id])->with('success', 'Bedrijf succesvol aangepast!');
    }

    public function destroy(DestroyCompanyRequest $request): RedirectResponse
    {
        $company = Company::find($request->route('company'));
        $company->delete();

        return redirect()->route('admin.companies')->with('success', 'Bedrijf succesvol verwijderd!');
    }

}
