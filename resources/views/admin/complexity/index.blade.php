@extends('layouts.main', ['title' => 'Complexiteit'])


@section('content')

    <div class="row">
        <div class="col-12">

            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <span>
                        Complexiteit <span class="small ms-1">Wachtwoord complexiteit/regels</span>
                    </span>
                    <a href="{{ route('admin.complexity.create') }}" class="btn btn-sm btn-light">
                        <i class="fa-duotone fa-solid fa-plus"></i>
                    </a>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table border mb-0">
                            <thead class="fw-semibold text-nowrap">
                                <tr class="align-middle">
                                    <th class="bg-body-secondary text-center">
                                        <i class="fa-duotone fa-solid fa-gear-complex"></i>
                                    </th>
                                    <th class="bg-body-secondary">Naam</th>
                                    <th class="bg-body-secondary">Omschrijving</th>
                                    <th class="bg-body-secondary">Lengte</th>
                                    <th class="bg-body-secondary">Status</th>
                                    <th class="bg-body-secondary">Activiteit</th>
                                    <th class="bg-body-secondary"></th>
                                </tr>
                            </thead>
                            <tbody>

                            @foreach($complexities as $complexity)
                                <tr class="align-middle">
                                    <td class="text-center">
                                        <div class="avatar avatar-md bg-primary-subtle">
                                            <i class="avatar-img fa-duotone fa-solid fa-{{ strtolower($complexity->name[0]) }} fa-xl text-danger"></i>
                                            @if ($complexity->is_active)
                                                <span class="avatar-status bg-success"></span>
                                            @else
                                                <span class="avatar-status bg-danger"></span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-nowrap">{{ $complexity->name }}</div>
                                        <div class="small text-body-secondary text-nowrap">
                                            Aangemaakt op: {{ $complexity->created_at->isoFormat('dddd, D MMMM YYYY') }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-nowrap">{{ $complexity->description }}</div>
                                    </td>
                                    <td>
                                        <div class="text-nowrap"><strong>{{ $complexity->length }}</strong> Tekens</div>
                                    </td>
                                    <td>
                                        @if ($complexity->is_active)
                                            <span class="badge bg-success">Actief</span>
                                        @else
                                            <span class="badge bg-danger">Inactief</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="small text-body-secondary">Laatst gebruikt</div>
                                        <div class="fw-semibold text-nowrap">
                                            {{ ($complexity->last_used) ? $complexity->last_used->isoFormat('D MMMM, Y H:mm') : 'Nooit' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-end">
                                            <a href="{{ route('admin.complexity.show', $complexity) }}" class="btn btn-sm btn-light">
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
