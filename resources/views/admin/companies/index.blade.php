@extends('layouts.main', ['title' => 'Bedrijven'])


@section('content')

    <div class="row">
        <div class="col-12">

            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <span>
                        Bedrijven <span class="small ms-1">Overzicht</span>
                    </span>
                    <a href="{{ route('admin.companies.create') }}" class="btn btn-sm btn-light">
                        <i class="fa-duotone fa-solid fa-plus"></i>
                    </a>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table border mb-0 dataTable">
                            <thead class="fw-semibold text-nowrap">
                            <tr class="align-middle">
                                <th class="bg-body-secondary text-center">
                                    <i class="fa-duotone fa-solid fa-gear-complex"></i>
                                </th>
                                <th class="bg-body-secondary">Naam</th>
                                <th class="bg-body-secondary">ALSO</th>
                                <th class="bg-body-secondary">BITD</th>
                                <th class="bg-body-secondary">DATTO</th>
                                <th class="bg-body-secondary"></th>
                            </tr>
                            </thead>
                            <tbody>

                                @foreach($companies as $company)
                                    <tr class="align-middle">
                                        <td class="text-center">
                                            <div class="avatar avatar-md bg-primary-subtle">
                                                <i class="avatar-img fa-duotone fa-solid fa-{{ strtolower($company->name[0]) }} fa-xl text-danger"></i>
                                                @if ($company->status === 'active')
                                                    <span class="avatar-status bg-success"></span>
                                                @else
                                                    <span class="avatar-status bg-danger"></span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-nowrap">{{ $company->name }}</div>
                                            <div class="small text-body-secondary text-nowrap">
                                                Aangemaakt op: {{ $company->created_at->isoFormat('dddd, D MMMM YYYY') }}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-nowrap">
                                                @if($company->also_id)
                                                    <i class="fa-duotone fa-solid fa-check text-success"></i>
                                                @else
                                                    <i class="fa-duotone fa-solid fa-times text-danger"></i>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-nowrap">
                                                @if($company->bitdefender_id)
                                                    <i class="fa-duotone fa-solid fa-check text-success"></i>
                                                @else
                                                    <i class="fa-duotone fa-solid fa-times text-danger"></i>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-nowrap">
                                                @if($company->datto_id)
                                                    <i class="fa-duotone fa-solid fa-check text-success"></i>
                                                @else
                                                    <i class="fa-duotone fa-solid fa-times text-danger"></i>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-end">
                                                <a href="{{ route('admin.companies.show', $company) }}" class="btn btn-sm btn-light">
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
