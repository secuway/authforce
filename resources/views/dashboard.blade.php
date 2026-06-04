@extends('layouts.main', ['title' => 'Wachtwoorden'])

@section('content')



    @php
        $defaultComplexity = $complexities->where(
            'is_default', true,
            'is_active', true
        )->first();
    @endphp

    <div class="row">
        <div class="col-12">

            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <span>
                        Wachtwoord Set <span class="small ms-1">Genereren</span>
                    </span>
                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-12 col-md-12">
                            <div class="mb-3">
                                <label for="password_set" class="form-label">Complexiteit Set</label>
                                <select class="form-select" name="password_set" id="password_set" aria-label="Selecteer">
                                    <option value="">Selecteer</option>
                                    @foreach ($sets as $set)
                                        <option value="{{ $set->id }}" {{ ($set->is_default) ? 'selected' : '' }}>{{ $set->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="set_zip_code" class="form-label">Postcode</label>
                                <input type="text" class="form-control" id="set_zip_code" name="set_zip_code" required>
                            </div>
                        </div>

                        <div class="col-6 col-md-4">
                            <div class="mb-3">
                                <label for="set_house_number" class="form-label">Huisnummer</label>
                                <input type="text" class="form-control" id="set_house_number" name="set_house_number" required>
                            </div>
                        </div>

                        <div class="col-6 col-md-2">
                            <div class="mb-3">
                                <label for="set_house_addition" class="form-label">Toevoeging</label>
                                <input type="text" class="form-control" id="set_house_addition" name="set_house_addition" required>
                            </div>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-12 col-md-12">

                            <div class="d-grid gap-2">
                                <button class="btn btn-primary" type="button" id="generate_password_set" data-baseurl="{{ url('/app/passwords/') }}">
                                    <i class="fa-duotone fa-solid fa-key me-2"></i> Genereren
                                </button>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>


    <div class="row">
        <div class="col-12">

            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center bg-body-secondary text-black">
                    <span>
                        Enkel wachtwoord <span class="small ms-1">Genereren</span>
                    </span>
                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-12 col-md-12">
                            <div class="mb-3">
                                <label for="complexity" class="form-label">Complexiteit</label>
                                <select class="form-select" name="complexity" id="complexity" aria-label="Selecteer">
                                    <option value="">Selecteer</option>
                                    @foreach ($complexities as $complexity)
                                        <option value="{{ $complexity->id }}" {{ ($defaultComplexity && $complexity->id === $defaultComplexity->id) ? 'selected' : '' }}>{{ $complexity->name }} (Lengte {{ $complexity->length }} Tekens)</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-12 col-md-12">
                            <div class="mb-3">
                                <label for="street_name" class="form-label">Vrij Veld</label>
                                <input type="text" class="form-control" id="field" name="field" required>
                            </div>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-12 col-md-12">

                            <div class="d-grid gap-2">
                                <button class="btn btn-primary" type="button" id="generate_password">
                                    <i class="fa-duotone fa-solid fa-key me-2"></i> Genereren
                                </button>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>

    <div class="modal fade" id="passwordModal" tabindex="-1" aria-labelledby="passwordModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Wachtwoord</h5>
                    <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="input-group mb-3">
                        <input type="password" value="" id="passwordModalValue" class="form-control" readonly>
                        <button class="btn btn-outline-secondary" type="button" id="passwordModalCopy">
                            <i class="fa-duotone fa-solid fa-copy"></i>
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Sluiten</button>
                </div>
            </div>
        </div>
    </div>

@endsection
