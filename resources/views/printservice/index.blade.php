@extends('layouts.main', ['title' => 'Print Service'])

@section('content')

    <div class="row">
        <div class="col-12">

            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <span>
                        Bedrijven <span class="small ms-1">print service</span>
                    </span>
                    <a href="{{ route('print-service.create') }}" class="btn btn-sm btn-light">
                        <i class="fa-duotone fa-solid fa-plus"></i>
                    </a>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table border mb-0">
                            <thead class="fw-semibold text-nowrap">
                            <tr class="align-middle">
                                <th class="bg-body-secondary text-center">
                                    <i class="fa-duotone fa-solid fa-print-magnifying-glass"></i>
                                </th>
                                <th class="bg-body-secondary">Naam</th>
                                <th class="bg-body-secondary">Locatie</th>
                                <th class="bg-body-secondary">Configuraties</th>
                                <th class="bg-body-secondary"></th>
                            </tr>
                            </thead>
                            <tbody>

                            @foreach($services as $service)
                                <tr class="align-middle">
                                    <td class="text-center">
                                        <div class="avatar avatar-md bg-primary-subtle">
                                            <img class="avatar-img" src="{{ asset('assets/img/company.png') }}" alt="Company">
                                            @if ($service->printerConfigs->count())
                                                <span class="avatar-status bg-success"></span>
                                            @else
                                                <span class="avatar-status bg-danger"></span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-nowrap">{{ $service->name }}</div>
                                        <div class="small text-body-secondary text-nowrap">
                                            Aangemaakt op: {{ $service->created_at->isoFormat('dddd, D MMMM YYYY') }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-nowrap">{{ $service->location }}</div>
                                    </td>
                                    <td>
                                        <div class="text-nowrap">{{ $service->printerConfigs->count() }}</div>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-end">
                                            <a href="{{ route('print-service.show', $service) }}" class="btn btn-sm btn-light">
                                                <i class="fa-duotone fa-solid fa-pen"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach

                            </tbody>
                        </table>
                    </div>

                </div>

            </div>

        </div>
    </div>

@endsection
