@extends('layouts.main', ['title' => 'Verbruik'])

@section('head')
    <script src="{{ asset('react/app.js') }}" defer></script>
@endsection

@section('content')

    <div class="row">
        <div class="col-12">

            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <span>
                        Verbruik <span class="small ms-1">Overzicht</span>
                    </span>
                    <div>

                        @if (auth()->user()->isAdmin() || auth()->user()->isFinancial())

                            <div class="btn-group">
                                <button type="button" class="btn btn-sm btn-light dropdown-toggle" data-coreui-toggle="dropdown" aria-expanded="false">
                                    <i class="fa-duotone fa-solid fa-cog"></i> Acties
                                </button>

                                <ul class="dropdown-menu">
                                    <li>
                                        <button class="dropdown-item" data-coreui-toggle="modal" data-coreui-target="#refreshModal">
                                            <i class="fa-duotone fa-solid fa-sync me-2"></i> Verversen
                                        </button>
                                    </li>
                                </ul>
                            </div>

                        @endif

                        <a href="{{ route('dashboard') }}" class="btn btn-sm btn-light">
                            <i class="fa-duotone fa-solid fa-arrow-left"></i>
                        </a>

                    </div>

                </div>

                <div class="card-body">

                    <div id="usage-component"></div>

                </div>

            </div>

        </div>
    </div>

    <div class="modal fade" id="refreshModal" tabindex="-1" aria-labelledby="refreshModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="refreshModalLabel">
                        Gegevens verversen
                    </h5>
                    <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="syncUsage">
                    <div class="row m-4">

                        <div class="col-12 hide-normal" id="syncUsageLoader">
                            <div class="text-center">
                                <i class="fa-duotone fa-solid fa-sync fa-spin fa-2x text-primary"></i>
                                <h5 class="mt-3">Gegevens worden ververst...</h5>
                                <p class="text-muted">Dit kan enkele minuten duren.</p>
                            </div>
                        </div>

                        <div class="col-12 hide-normal" id="syncUsageSuccess">
                            <div class="text-center">
                                <i class="fa-duotone fa-solid fa-check fa-2x text-success"></i>
                                <h5 class="mt-3" id="syncUsageMessage"></h5>
                                <p class="text-muted" id="syncUsageMessage">
                                    Dit kan enkele minuten duren.
                                </p>
                            </div>
                        </div>

                        <div class="col-12 hide-normal" id="syncUsageError">
                            <div class="text-center">
                                <i class="fa-duotone fa-solid fa-xmark fa-2x text-danger"></i>
                                <h5 class="mt-3">Er is een fout opgetreden!</h5>
                                <p class="text-muted">Er is een fout opgetreden bij het verversen van de gegevens.</p>
                                <p class="text-muted" id="syncUsageErrorMessage"></p>
                            </div>
                        </div>

                        <div class="col-12" id="syncUsageForm">
                            <div class="mb-3">
                                <label for="name" class="form-label">Maand</label>
                                <select class="form-select" id="usageMonth" name="month">

                                    @php
                                        $months = [
                                            '01' => 'januari',
                                            '02' => 'februari',
                                            '03' => 'maart',
                                            '04' => 'april',
                                            '05' => 'mei',
                                            '06' => 'juni',
                                            '07' => 'juli',
                                            '08' => 'augustus',
                                            '09' => 'september',
                                            '10' => 'oktober',
                                            '11' => 'november',
                                            '12' => 'december'
                                        ];
                                    @endphp

                                    @foreach($months as $key => $month)
                                        <option value="{{ $key }}" {{ ((int)$key === (int)date('m')) ? 'selected' : '' }}>{{ $month }}</option>
                                    @endforeach

                                </select>
                            </div>


                            <div class="mb-3">
                                <label for="name" class="form-label">Maand</label>
                                <select class="form-select" id="usageYear" name="month">

                                    @php
                                        $years = [];
                                        for ($i = 0; $i < 5; $i++) {
                                            $years[date('Y') - $i] = date('Y') - $i;
                                        }
                                        $years = array_reverse($years);
                                    @endphp


                                    @foreach($years as $key => $year)
                                        <option value="{{ $year }}" {{ ($year === (int)date('Y')) ? 'selected' : '' }}>{{ $year }}</option>
                                    @endforeach

                                </select>
                            </div>

                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Annuleren</button>
                    <button type="button" class="btn btn-primary" id="refreshUsageData">Verversen</button>
                    <button type="button" class="btn btn-success hide-normal" id="readyCloseButton" data-coreui-dismiss="modal">
                        <i class="fa-duotone fa-solid fa-check"></i> Sluiten
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection
