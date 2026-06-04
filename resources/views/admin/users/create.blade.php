@extends('layouts.main', ['title' => 'Gebruiker Aanmaken'])

@section('content')

    <div class="row">
        <div class="col-12">

            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <span>
                        Gebruiker <span class="small ms-1">aanmaken</span>
                    </span>
                    <a href="{{ route('admin.users') }}" class="btn btn-sm btn-light">
                        <i class="fa-duotone fa-solid fa-arrow-left"></i>
                    </a>
                </div>

                <form method="POST" class="needs-validation" action="{{ route('admin.users.store') }}" novalidate>
                    @csrf

                    <div class="card-body">

                        <div class="row">
                            <div class="col-12 col-md-12 mt-2">
                                <div class="text-uppercase text-body-secondary small border-bottom">
                                    <strong>Algemeen</strong>
                                </div>
                            </div>
                        </div>

                        <div class="row m-4">

                            <div class="col-12 col-md-6">

                                <div class="mb-3">
                                    <label for="name" class="form-label">Naam</label>
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Naam" required>
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label">Wachtwoord</label>
                                    <input type="password" class="form-control" id="password" name="password" placeholder="***" required>
                                </div>

                            </div>

                            <div class="col-12 col-md-6">

                                <div class="mb-3">
                                    <label for="email" class="form-label">E-mail</label>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="email@example.nl" required>
                                </div>

                                <div class="mb-3">
                                    <label for="confirm_password" class="form-label">Bevestig wachtwoord</label>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="***" required>
                                </div>

                            </div>

                        </div>

                        <div class="row">
                            <div class="col-12 col-md-12 mt-2">
                                <div class="text-uppercase text-body-secondary small border-bottom">
                                    <strong>Status</strong>
                                </div>
                            </div>
                        </div>

                        <div class="row m-4">

                            <div class="col-12 col-md-6">

                                <div class="mb-3">
                                    <label for="role" class="form-label">Rol</label>
                                    <select name="role" class="form-select" aria-label="Selecteer" required>
                                        <option value="user" selected>Gebruiker</option>
                                        <option value="financial">Financieel</option>
                                        <option value="super_admin">Administrator</option>
                                    </select>
                                </div>

                            </div>

                            <div class="col-12 col-md-6">

                                <div class="mb-3">
                                    <label for="is_enabled" class="form-label">Actief</label>
                                    <select name="is_enabled" class="form-select" aria-label="Selecteer" required>
                                        <option value="1">Ja</option>
                                        <option value="0">Nee</option>
                                    </select>
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="card-footer text-end">
                        <button type="submit" class="btn btn-primary">Opslaan</button>

                        <a href="{{ route('admin.users') }}" class="btn btn-warning text-white">Annuleren</a>
                    </div>

                </form>

            </div>

        </div>
    </div>

@endsection
