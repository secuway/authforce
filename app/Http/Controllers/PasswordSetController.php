<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePasswordSet;
use App\Models\PasswordComplexityRule;
use App\Models\PasswordSetCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\PasswordSet;
use App\Http\Requests\StorePasswordSet;

class PasswordSetController extends Controller
{
    public function index(): View
    {
        return view('admin.password_sets.index', [
            'sets' => PasswordSet::all(),
        ]);
    }

    public function show(Request $request): View
    {
        return view('admin.password_sets.show', [
            'set' => PasswordSet::find($request->route('set')),
            'categories' => PasswordSetCategory::where('password_set_id', $request->route('set'))->orderBy('order')->get(),
            'complexities' => PasswordComplexityRule::all(),
        ]);
    }

    public function create(): View
    {
        return view('admin.password_sets.create', [
            'complexities' => PasswordComplexityRule::all(),
        ]);
    }

    public function store(StorePasswordSet $request): RedirectResponse
    {
        if ($request->is_default) {
            PasswordSet::where('is_default', true)->update(['is_default' => false]);
        }

        $set = PasswordSet::create($request->validated());
        $set->save();

        return redirect()->route('admin.password-sets.show', ['set' => $set->id])->with('success', 'Set successfully created!');
    }

    public function update(UpdatePasswordSet $request): RedirectResponse
    {
        $set = PasswordSet::find($request->route('set'));

        if ($request->is_default) {
            PasswordSet::where('is_default', true)->update(['is_default' => false]);
        }

        $set->update($request->validated());

        $set->save();

        return redirect()->route('admin.password-sets.show', ['set' => $set->id])->with('success', 'Set successfully updated!');
    }

}
