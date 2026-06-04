@extends('layouts.main', ['title' => 'Complexiteit Aanmaken'])

@section('content')

    <div class="row">
        <div class="col-12">

            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <span>
                        Aanmaken <span class="small ms-1">nieuwe complexiteit regel</span>
                    </span>
                    <a href="{{ route('admin.complexity') }}" class="btn btn-sm btn-light">
                        <i class="fa-duotone fa-solid fa-arrow-left"></i>
                    </a>
                </div>

                <form method="POST" class="needs-validation" action="{{ route('admin.complexity.store') }}" novalidate>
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

                            </div>

                            <div class="col-12 col-md-6">

                                <div class="mb-3">
                                    <label for="description" class="form-label">Omschrijving</label>
                                    <input type="text" class="form-control" id="description" name="description" placeholder="Omschrijving">
                                </div>

                            </div>

                            <div class="col-12 col-md-12">

                                <div class="mb-3">
                                    <label for="length" class="form-label">Lengte</label>
                                    <input type="number" class="form-control" value="12" id="length" name="length" placeholder="Lengte Wachtwoord" required>
                                </div>

                            </div>

                            <div class="col-12 col-md-12">

                                <div class="mb-3">
                                    <label for="minimal_special" class="form-label">Gebruik minimaal speciale tekens</label>
                                    <select name="minimal_special" class="form-select" aria-label="Selecteer">
                                        <option value="1">Ja</option>
                                        <option value="0" selected>Nee</option>
                                    </select>
                                </div>

                                <div class="form-text">
                                    De volgende speciale teken worden gebruikt: <strong>!@#$&()=+</strong> bijvoorbeeld voor ILO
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
                                    <label for="is_active" class="form-label">Actief</label>
                                    <select name="is_active" class="form-select" aria-label="Selecteer">
                                        <option value="1" selected>Ja</option>
                                        <option value="0">Nee</option>
                                    </select>
                                </div>

                            </div>

                            <div class="col-12 col-md-6">

                                <div class="mb-3">
                                    <label for="is_default" class="form-label">Standaard</label>
                                    <select name="is_default" class="form-select" aria-label="Selecteer">
                                        <option value="1">Ja</option>
                                        <option value="0" selected>Nee</option>
                                    </select>
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="card-footer text-end">
                        <input type="hidden" name="genkey" value="{{ Str::random(32) }}">
                        <button type="submit" class="btn btn-primary">Opslaan</button>
                        <a href="{{ route('admin.complexity') }}" class="btn btn-danger text-white">Annuleren</a>
                    </div>

                </form>

            </div>

        </div>
    </div>

@endsection
