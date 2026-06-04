<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreComplexityRequest;
use App\Http\Requests\UpdateComplexityRequest;
use App\Http\Requests\DestroyComplexityRequest;
use App\Models\PasswordComplexityRule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComplexityController extends Controller
{
    public function index(): View
    {
        return view('admin.complexity.index', [
            'complexities' => PasswordComplexityRule::all(),
        ]);
    }

    public function show(Request $request): View
    {
        return view('admin.complexity.show', [
            'complexity' => PasswordComplexityRule::find($request->route('complexity')),
        ]);
    }

    public function create(): View
    {
        return view('admin.complexity.create');
    }

    public function store(StoreComplexityRequest $request): RedirectResponse
    {
        $complexity = PasswordComplexityRule::create($request->validated());
        $complexity->save();

        return redirect()->route('admin.complexity.show', ['complexity' => $complexity->id])->with('success', 'Regel succesvol aangemaakt!');
    }

    public function update(UpdateComplexityRequest $request): RedirectResponse
    {
        $complexity = PasswordComplexityRule::find($request->route('complexity'));
        $complexity->update($request->validated());

        return redirect()->route('admin.complexity.show', ['complexity' => $complexity->id])->with('success', 'Regel succesvol aangepast!');
    }

    public function destroy(DestroyComplexityRequest $request): RedirectResponse
    {
        $complexity = PasswordComplexityRule::find($request->route('complexity'));

        if (!$complexity->is_deletable) {
            return redirect()->route('admin.complexity.show', ['complexity' => $complexity->id])->with('error', 'Deze regel kan niet verwijderd worden!');
        }

        $complexity->delete();

        return redirect()->route('admin.complexity')->with('success', 'Regel succesvol verwijderd!');
    }

}
