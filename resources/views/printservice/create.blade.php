@extends('layouts.main', ['title' => 'Aanmaken'])

@section('content')

    <div class="row">
        <div class="col-12">

            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <span>
                        Aanmaken <span class="small ms-1">bedrijf en printer</span>
                    </span>
                    <a href="{{ route('print-service') }}" class="btn btn-sm btn-light">
                        <i class="fa-duotone fa-solid fa-arrow-left"></i>
                    </a>
                </div>

                <form method="POST" enctype="multipart/form-data" class="needs-validation" action="{{ route('print-service.store') }}" novalidate>
                    @csrf

                    <div class="card-body">

                        <div class="row">
                            <div class="col-12 col-md-12 mt-2">
                                <div class="text-uppercase text-body-secondary small border-bottom">
                                    <strong>Bedrijf</strong>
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
                                    <label for="location" class="form-label">
                                        Locatie <span class="small text-muted">(optioneel)</span>
                                    </label>
                                    <input type="text" class="form-control" id="location" name="location" placeholder="Nieuwleusen">
                                </div>

                            </div>

                            <div class="col-12 col-md-6">

                                <div class="mb-3">
                                    <label for="uuid" class="form-label">
                                        Uniek ID
                                    </label>
                                    <input type="text" value="{{ $uuid }}" class="form-control" id="uuid" name="uuid" placeholder="Uniek ID" required readonly>
                                </div>

                            </div>

                            <div class="col-12 col-md-6">

                                <div class="mb-3">
                                    <label for="password" class="form-label">Wachtwoord</label>
                                    <div class="input-group mb-3">
                                        <input type="password" class="form-control" value="{{ Str::random(12) }}" id="password" name="password" placeholder="*********" required>
                                        <button class="btn btn-outline-secondary" id="display_password" type="button">
                                            <i class="fa-duotone fa-solid fa-eye"></i>
                                        </button>
                                    </div>
                                </div>

                            </div>

                        </div>

                        <div class="row">
                            <div class="col-12 col-md-12 mt-2">
                                <div class="text-uppercase text-body-secondary small border-bottom">
                                    <strong>Contact</strong>
                                </div>
                            </div>
                        </div>

                        <div class="row m-4">

                            <div class="col-12 col-md-4">

                                <div class="mb-3">
                                    <label for="contact_name" class="form-label">
                                        Naam <span class="small text-muted">(optioneel)</span>
                                    </label>
                                    <input type="text" class="form-control" id="contact_name" name="contact_name" placeholder="Contact Naam">
                                </div>

                            </div>

                            <div class="col-12 col-md-4">

                                <div class="mb-3">
                                    <label for="contact_email" class="form-label">
                                        E-mail <span class="small text-muted">(optioneel)</span>
                                    </label>
                                    <input type="email" class="form-control" id="contact_email" name="contact_email" placeholder="Contact E-mail">
                                </div>

                            </div>

                            <div class="col-12 col-md-4">

                                <div class="mb-3">
                                    <label for="contact_phone" class="form-label">
                                        Telefoon <span class="small text-muted">(optioneel)</span>
                                    </label>
                                    <input type="text" class="form-control" id="contact_phone" name="contact_phone" placeholder="Contact Telefoon">
                                </div>

                            </div>

                        </div>

                        @include('printservice.partials._printer')

                    </div>

                    <div class="card-footer d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Aanmaken</button>

                        <a href="{{ route('print-service') }}" class="btn btn-light ms-2">Annuleren</a>
                    </div>

                </form>

            </div>

        </div>
    </div>

@endsection
