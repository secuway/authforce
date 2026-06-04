@extends('layouts.main', ['title' => 'Printer - ' . $printer->name])

@section('content')

    <div class="row">

        <div class="col-12">

            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <span>
                        Merk <span class="small ms-1">{{ $printer->name }}</span>
                    </span>
                    <a href="{{ route('admin.users') }}" class="btn btn-sm btn-light">
                        <i class="fa-duotone fa-solid fa-arrow-left"></i>
                    </a>
                </div>

                <form method="POST" enctype="multipart/form-data" class="needs-validation" action="{{ route('admin.printers.brands.update', ['brand' => $printer->id]) }}" novalidate>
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
                                    <input type="text" class="form-control" value="{{ $printer->name }}" id="name" name="name" placeholder="Naam" required>
                                </div>

                                <div class="mb-3">
                                    <label for="logoFile" class="form-label">Logo</label>
                                    <input type="file" accept="image" class="form-control" id="logoFile" name="logoFile" placeholder="Logo">
                                    <input type="hidden" name="logo" value="{{ $printer->logo }}">
                                </div>

                            </div>

                            <div class="col-12 col-md-6">

                                <div class="mb-3">
                                    <label for="description" class="form-label">Omschrijving</label>
                                    <input type="text" class="form-control" value="{{ $printer->description }}" id="description" name="description" placeholder="Omschrijving">
                                </div>

                                <div class="mb-3">
                                    <label for="confirm_password" class="form-label">Website</label>
                                    <input type="text" class="form-control" value="{{ $printer->website }}" id="website" name="website" placeholder="Website">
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

                            <div class="col-12 col-md-6">

                                <div class="mb-3">
                                    <label for="support_email" class="form-label">Support E-mail</label>
                                    <input type="email" class="form-control" value="{{ $printer->support_email }}" id="support_email" name="support_email">
                                </div>

                            </div>

                            <div class="col-12 col-md-6">

                                <div class="mb-3">
                                    <label for="support_phone" class="form-label">Support Telefoonnummer</label>
                                    <input type="text" class="form-control" value="{{ $printer->support_phone }}" id="support_phone" name="support_phone">
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="card-footer text-end">
                        <button type="submit" class="btn btn-primary">Opslaan</button>

                        <button type="button" class="btn btn-danger text-white" data-coreui-toggle="modal" data-coreui-target="#deleteModal">Verwijderen</button>
                        <a href="{{ route('admin.printers') }}" class="btn btn-warning text-white ms-2">Annuleren</a>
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
                    Weet je zeker dat je dit merk wilt verwijderen?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Annuleren</button>
                    <form method="POST" action="{{ route('admin.printers.brands.destroy', ['brand' => $printer->id]) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger text-white">Verwijderen</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
