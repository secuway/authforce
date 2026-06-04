@extends('layouts.main', ['title' => 'Wachtwoordset - ' . $set->name])

@section('content')

    <div class="row">
        <div class="col-12">

            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <span>
                        Aanmaken <span class="small ms-1">nieuwe wachtwoordset</span>
                    </span>
                    <a href="{{ route('admin.password-sets') }}" class="btn btn-sm btn-light">
                        <i class="fa-duotone fa-solid fa-arrow-left"></i>
                    </a>
                </div>

                <form method="POST" class="needs-validation" id="password_sets_form" action="{{ route('admin.password-sets.update', [$set]) }}" novalidate>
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
                                    <input type="text" class="form-control" value="{{ $set->name }}" id="name" name="name" placeholder="Naam" required>
                                </div>

                            </div>

                            <div class="col-12 col-md-6">

                                <div class="mb-3">
                                    <label for="description" class="form-label">Omschrijving</label>
                                    <input type="text" class="form-control" {{ $set->description }} id="description" name="description" placeholder="Omschrijving">
                                </div>

                            </div>

                            <div class="col-12 col-md-6">

                                <div class="mb-3">
                                    <label for="is_active" class="form-label">Actief</label>
                                    <select name="is_active" class="form-select" aria-label="Selecteer">
                                        <option value="1" {{ ($set->is_active) ? 'selected' : '' }}>Ja</option>
                                        <option value="0" {{ (!$set->is_active) ? 'selected' : '' }}>Nee</option>
                                    </select>
                                </div>

                            </div>

                            <div class="col-12 col-md-6">

                                <div class="mb-3">
                                    <label for="is_default" class="form-label">Standaard</label>
                                    <select name="is_default" class="form-select" aria-label="Selecteer">
                                        <option value="1" {{ ($set->is_default) ? 'selected' : '' }}>Ja</option>
                                        <option value="0" {{ (!$set->is_default) ? 'selected' : '' }}>Nee</option>
                                    </select>
                                </div>

                                <input type="hidden" name="list_structure" id="list_structure" value="{{ $set->list_structure }}">

                            </div>

                        </div>

                    </div>

                    <div class="card-footer text-end">
                        <button type="submit" class="btn btn-primary">Opslaan</button>

                        <a href="{{ route('admin.password-sets') }}" class="btn btn-warning text-white">Annuleren</a>

                        <button type="button" class="btn btn-danger text-white" data-coreui-toggle="modal" data-coreui-target="#deleteModal">Verwijderen</button>
                    </div>

                </form>
            </div>

            @include('admin.password_sets.partials._categories')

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
                    Weet je zeker dat je deze wachtwoordset wilt verwijderen?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Annuleren</button>
                    <form method="POST" action="{{ route('admin.password-sets.destroy', ['set' => $set->id]) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger text-white">Verwijderen</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
