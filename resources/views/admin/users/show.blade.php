@extends('layouts.main', ['title' => 'Gebruiker - ' . $user->name])

@section('content')

    <div class="row">

        @if(!$user->is_local_user)
            <div class="col-12">

                <div class="callout callout-info">
                    <div class="bd-callout bd-callout-info">
                        <strong>Externe gebruiker :</strong>
                        <span>Het e-mail adres en wachtwoord van externe gebruikers kunnen niet aangepast worden.</span>
                    </div>
                </div>

            </div>
        @endif

        <div class="col-12">

            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <span>
                        Gebruiker <span class="small ms-1">{{ $user->name }}</span>
                    </span>
                    <a href="{{ route('admin.users') }}" class="btn btn-sm btn-light">
                        <i class="fa-duotone fa-solid fa-arrow-left"></i>
                    </a>
                </div>

                <form method="POST" class="needs-validation" action="{{ route('admin.users.update', ['user' => $user->id]) }}" novalidate>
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
                                    <input type="text" class="form-control" value="{{ $user->name }}" id="name" name="name" placeholder="Naam" required>
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label">Wachtwoord</label>
                                    <input type="password" class="form-control" value="" id="password" name="password" placeholder="***" {{ (!$user->is_local_user) ?: 'required' }} {{ ($user->is_local_user) ?: 'disabled' }}>
                                </div>

                            </div>

                            <div class="col-12 col-md-6">

                                <div class="mb-3">
                                    <label for="email" class="form-label">E-mail</label>
                                    <input type="email" class="form-control" value="{{ $user->email }}" id="email" name="email" placeholder="email@example.nl" required {{ ($user->is_local_user) ?: 'disabled' }}>
                                </div>

                                <div class="mb-3">
                                    <label for="confirm_password" class="form-label">Bevestig wachtwoord</label>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="***" required {{ ($user->is_local_user) ?: 'disabled' }}>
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
                                    <select name="role" class="form-select" aria-label="Selecteer">
                                        <option value="user" {{ ($user->role == 'user') ? 'selected' : '' }}>
                                            Gebruiker
                                        </option>
                                        <option value="financial" {{ ($user->role == 'financial') ? 'selected' : '' }}>
                                            Financieel
                                        </option>
                                        <option value="super_admin" {{ ($user->role == 'super_admin') ? 'selected' : '' }}>
                                            Administrator
                                        </option>
                                    </select>
                                </div>

                            </div>

                            <div class="col-12 col-md-6">

                                <div class="mb-3">
                                    <label for="is_enabled" class="form-label">Actief</label>
                                    <select name="is_enabled" class="form-select" aria-label="Selecteer">
                                        <option value="1" {{ ($user->is_enabled) ? 'selected' : '' }}>Ja</option>
                                        <option value="0" {{ (!$user->is_enabled) ? 'selected' : '' }}>Nee</option>
                                    </select>
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="card-footer text-end">
                        <button type="submit" class="btn btn-primary">Opslaan</button>

                        <a href="{{ route('admin.users') }}" class="btn btn-warning text-white">Annuleren</a>

                        @if ($user->is_local_user)
                            <button type="button" class="btn btn-danger text-white" data-coreui-toggle="modal" data-coreui-target="#deleteModal">Verwijderen</button>
                        @endif

                    </div>

                </form>

            </div>

        </div>
    </div>

    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Verwijderen</h5>
                    <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Weet je zeker dat je deze gebruiker wilt verwijderen?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Annuleren</button>
                    <form method="POST" action="{{ route('admin.users.destroy', ['user' => $user->id]) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger text-white">Verwijderen</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
