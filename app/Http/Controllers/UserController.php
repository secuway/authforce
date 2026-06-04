<?php

namespace App\Http\Controllers;

use App\Http\Requests\DestroyUserRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\User;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::all(),
        ]);
    }

    public function show(User $user): View
    {
        return view('admin.users.show', [
            'user' => $user,
        ]);
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $user = User::create($request->validated());
        $user->save();

        return redirect()->route('admin.users.show', ['user' => $user->id])->with('success', 'Gebruiker succesvol aangemaakt!');
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        if (empty($request->password)) {
            $request->request->remove('password');
            $request->request->remove('confirm_password');
        }

        $user->update($request->validated());

        return redirect()->route('admin.users.show', ['user' => $user->id])->with('success', 'Gebruiker succesvol aangepast!');
    }

    public function destroy(DestroyUserRequest $request): RedirectResponse
    {
        $user = User::find($request->route('user'));
        $superAdmins = User::where('role', 'super_admin')->count();

        if ($superAdmins === 1 && $user->role === 'super_admin') {
            return redirect()->route('admin.users.show', ['user' => $user->id])->with('error', 'Dit is de laatste administrator, deze kan niet verwijderd worden!');
        }

        if (!$user->is_local_user) {
            return redirect()->route('admin.users.show', ['user' => $user->id])->with('error', 'Alleen lokale gebruikers kunnen verwijderd worden!');
        }

        $user->delete();
        return redirect()->route('admin.users')->with('success', 'Gebruiker succesvol verwijderd!');
    }

}
