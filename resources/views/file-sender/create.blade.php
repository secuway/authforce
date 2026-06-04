@extends('layouts.main', ['title' => 'Nieuwe bestanden versturen'])

@section('head')
    <script src="{{ asset('react/app.js') }}" defer></script>
@endsection

@section('content')

    <div class="row">
        <div class="col-12">

            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <span>
                        Bestand <span class="small ms-1">versturen</span>
                    </span>
                    <a href="{{ route('file-sender') }}" class="btn btn-sm btn-light">
                        <i class="fa-duotone fa-solid fa-arrow-left"></i>
                    </a>
                </div>

                <form method="POST" class="needs-validation" action="{{ route('file-sender.store') }}" novalidate>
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
                                    <label for="customer_name" class="form-label">Naam Ontvanger</label>
                                    <input type="text" class="form-control" id="customer_name" name="customer_name" placeholder="Naam Ontvanger">
                                </div>

                            </div>

                            <div class="col-12 col-md-6">

                                <div class="mb-3">
                                    <label for="customer_email" class="form-label">E-mail Ontvanger</label>
                                    <input type="email" class="form-control" id="customer_email" name="customer_email" placeholder="E-mail Ontvanger" required>
                                </div>

                            </div>

                            <div class="col-12 col-md-12">

                                <div class="mb-3">
                                    <label for="password" class="form-label">Wachtwoord</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" value="{{ Str::random(16) }}" id="password" name="password" placeholder="***" required>
                                        <button class="btn btn-outline-secondary" type="button" id="display_password">
                                            <i class="fa-duotone fa-solid fa-eye"></i>
                                        </button>
                                    </div>
                                </div>

                            </div>

                            <div class="col-12 col-md-12">

                                    <div class="mb-3">
                                        <label for="message" class="form-label">Bericht</label>
                                        <textarea class="form-control" id="message" name="message" rows="3" placeholder="Bericht"></textarea>
                                    </div>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-12 col-md-12 mt-2">
                                <div class="text-uppercase text-body-secondary small border-bottom">
                                    <strong>Beperkingen</strong>
                                </div>
                            </div>
                        </div>

                        <div class="row m-4">

                            <div class="col-12 col-md-6">

                                <div class="mb-3">
                                    <label for="max_downloads" class="form-label text-nowrap">Max. Downloads</label>
                                    <input type="number" class="form-control" id="max_downloads" name="max_downloads" value="1" required>
                                </div>

                            </div>

                            <div class="col-12 col-md-6">

                                <div class="mb-3">
                                    <label for="expires_at" class="form-label text-nowrap">Verloopt op</label>
                                    <input type="datetime-local" class="form-control" id="expires_at" value="{{ now()->addDay(1) }}" name="expires_at" required>
                                </div>

                            </div>

                        </div>

                        <div class="row">
                            <div class="col-12 col-md-12 mt-2">
                                <div class="text-uppercase text-body-secondary small border-bottom">
                                    <strong>Bestanden</strong>
                                </div>
                            </div>
                        </div>

                        <div class="row m-4">

                            <div class="col-12 col-md-12">
                                <div class="text-center">
                                    <div class="text-muted small mb-1">
                                        Maximaal <strong>{{ maxUploadSize() }}</strong> per bestand.
                                    </div>
                                </div>
                            </div>

                            <div id="file-sender-uploader" data-upload-url="{{ route('file-sender.upload-file') }}" class="col-12 col-md-12"></div>

                        </div>

                    </div>

                    <div class="card-footer text-end">
                        <button type="submit" class="btn btn-primary">Opslaan</button>

                        <a href="{{ route('file-sender') }}" class="btn btn-warning text-white">Annuleren</a>
                    </div>

                </form>

            </div>

        </div>
    </div>

@endsection
