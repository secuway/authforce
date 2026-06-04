@extends('layouts.main', ['title' => 'Complexiteit - ' . $complexity->name])

@section('content')

    <div class="row">

        @if(!$complexity->is_deletable)
            <div class="col-12">

                <div class="callout callout-info">
                    <div class="bd-callout bd-callout-info">
                        <strong>Wachtwoord complexiteit gebruikt :</strong>
                        <span>Deze regel is <strong>{{ $complexity->times_used }}</strong> keer gebruikt, en kan daarom niet worden verwijderd of aangepast.</span>
                    </div>
                </div>

            </div>
        @endif

        <div class="col-12">

            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <span>
                        Updaten <span class="small ms-1">Regel : {{ $complexity->name }}</span>
                    </span>
                    <a href="{{ route('admin.complexity') }}" class="btn btn-sm btn-light">
                        <i class="fa-duotone fa-solid fa-arrow-left"></i>
                    </a>
                </div>

                <form method="POST" class="needs-validation" action="{{ route('admin.complexity.update', ['complexity' => $complexity->id]) }}" novalidate>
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
                                    <input type="text" class="form-control" value="{{ $complexity->name }}" id="name" name="name" placeholder="Naam" required>
                                </div>

                            </div>

                            <div class="col-12 col-md-6">

                                <div class="mb-3">
                                    <label for="description" class="form-label">Omschrijving</label>
                                    <input type="text" class="form-control" value="{{ $complexity->description }}" id="description" name="description" placeholder="Omschrijving">
                                </div>

                            </div>

                            <div class="col-12 col-md-12">

                                <div class="mb-3">
                                    <label for="length" class="form-label">Lengte</label>
                                    <input type="number" class="form-control" value="{{ $complexity->length }}" id="length" name="length" placeholder="Lengte Wachtwoord" required {{ ($complexity->is_deletable) ?: 'disabled' }}>
                                </div>

                            </div>

                            <div class="col-12 col-md-12">
                                <div class="mb-3">
                                    <label for="minimal_special" class="form-label">Gebruik minimaal speciale tekens</label>
                                    <select name="minimal_special" class="form-select" aria-label="Selecteer">
                                        <option value="1" {{ ($complexity->minimal_special) ? 'selected' : '' }}>Ja</option>
                                        <option value="0" {{ (!$complexity->minimal_special) ? 'selected' : '' }}>Nee</option>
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
                                        <option value="1" {{ ($complexity->is_active) ? 'selected' : '' }}>Ja</option>
                                        <option value="0" {{ (!$complexity->is_active) ? 'selected' : '' }}>Nee</option>
                                    </select>
                                </div>

                            </div>

                            <div class="col-12 col-md-6">

                                <div class="mb-3">
                                    <label for="is_default" class="form-label">Standaard</label>
                                    <select name="is_default" class="form-select" aria-label="Selecteer">
                                        <option value="1" {{ ($complexity->is_default) ? 'selected' : '' }}>Ja</option>
                                        <option value="0" {{ (!$complexity->is_default) ? 'selected' : '' }}>Nee</option>
                                    </select>
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="card-footer text-end">
                        <input type="hidden" name="genkey" value="{{ ($complexity->genkey) ?: Str::random(32) }}">
                        <button type="submit" class="btn btn-primary">Opslaan</button>
                        <a href="{{ route('admin.complexity') }}" class="btn btn-warning text-white">Annuleren</a>
                        @if ($complexity->is_deletable)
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
                    Weet je zeker dat je deze regel wilt verwijderen?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Annuleren</button>
                    <form method="POST" action="{{ route('admin.complexity.destroy', ['complexity' => $complexity->id]) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger text-white">Verwijderen</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
