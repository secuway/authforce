@extends('layouts.main', ['title' => 'Bedrijf Aanmaken'])

@section('content')

    <div class="row">
        <div class="col-12">

            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <span>
                        Bedrijf <span class="small ms-1">aanmaken</span>
                    </span>
                    <a href="{{ route('admin.companies') }}" class="btn btn-sm btn-light">
                        <i class="fa-duotone fa-solid fa-arrow-left"></i>
                    </a>
                </div>

                <form method="POST" class="needs-validation" action="{{ route('admin.companies.store') }}" novalidate>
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

                            <div class="col-12">

                                <div class="mb-3">
                                    <label for="name" class="form-label">Bedrijfsnaam</label>
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Bedrijfsnaam" required>
                                </div>

                            </div>

                            <div class="col-12 col-md-2">

                                <div class="mb-3">
                                    <label for="zip_code" class="form-label">Postcode</label>
                                    <input type="text" class="form-control" id="zip_code" name="zip_code" placeholder="7711XC">
                                </div>

                            </div>

                            <div class="col-12 col-md-4">

                                <div class="mb-3">
                                    <label for="street" class="form-label">Straatnaam</label>
                                    <input type="text" class="form-control" id="street" name="street" placeholder="Wieken">
                                </div>

                            </div>

                            <div class="col-12 col-md-2">

                                <div class="mb-3">
                                    <label for="house_number" class="form-label">Huisnummer</label>
                                    <input type="text" class="form-control" id="house_number" name="house_number" placeholder="12">
                                </div>

                            </div>

                            <div class="col-12 col-md-4">

                                <div class="mb-3">
                                    <label for="city" class="form-label">Woonplaats</label>
                                    <input type="text" class="form-control" id="city" name="city" placeholder="Nieuwleusen">
                                </div>

                            </div>

                        </div>

                        <input type="hidden" name="uuid" id="uuid" value="{{ Str::uuid() }}">

                    </div>

                    <div class="card-footer text-end">
                        <button type="submit" class="btn btn-primary">Opslaan</button>

                        <a href="{{ route('admin.companies') }}" class="btn btn-danger text-white">Annuleren</a>

                    </div>

                </form>

            </div>

        </div>
    </div>

@endsection
