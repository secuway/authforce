@extends('layouts.main', ['title' => 'Printers'])

@section('content')

    <div class="row">
        <div class="col-12">

            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <span>
                        Printers <span class="small ms-1">Alle printers op een rijtje</span>
                    </span>
                    <a href="{{ route('admin.printers.create') }}" class="btn btn-sm btn-light">
                        <i class="fa-duotone fa-solid fa-plus"></i>
                    </a>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table border mb-0">
                            <thead class="fw-semibold text-nowrap">
                            <tr class="align-middle">
                                <th class="bg-body-secondary text-center">
                                    <i class="fa-duotone fa-solid fa-users-class"></i>
                                </th>
                                <th class="bg-body-secondary">Merk</th>
                                <th class="bg-body-secondary">Modellen</th>
                                <th class="bg-body-secondary">Website</th>
                                <th class="bg-body-secondary">E-mail</th>
                                <th class="bg-body-secondary">Telefoon</th>
                                <th class="bg-body-secondary"></th>
                            </tr>
                            </thead>
                            <tbody>

                            @foreach($printers as $printer)
                                <tr class="align-middle">
                                    <td class="text-center">
                                        @if ($printer->logo)
                                            <div class="avatar avatar-md"><img class="avatar-img" src="{{ asset('storage/brands/' . $printer->logo) }}" alt="{{ $printer->name }}">
                                                @if ($printer->models->count() > 0)
                                                    <span class="avatar-status bg-success"></span>
                                                @else
                                                    <span class="avatar-status bg-danger"></span>
                                                @endif
                                            </div>
                                        @else
                                            <div class="avatar avatar-md"><img class="avatar-img" src="{{ asset('assets/img/avatars/1.png') }}" alt="{{ $printer->name }}">
                                                @if ($printer->models->count() > 0)
                                                    <span class="avatar-status bg-success"></span>
                                                @else
                                                    <span class="avatar-status bg-danger"></span>
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="text-nowrap">
                                            {{ $printer->name }}
                                        </div>
                                        <div class="small text-body-secondary text-nowrap">
                                            Aangemaakt op: {{ $printer->created_at->isoFormat('dddd, D MMMM YYYY') }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-nowrap">{{ $printer->models->count() }} </div>
                                    </td>
                                    <td>
                                        <div class="text-nowrap">{{ $printer->website ?? '--' }} </div>
                                    </td>
                                    <td>
                                        <div class="text-nowrap">{{ $printer->support_email ?? '--' }}</div>
                                    </td>
                                    <td>
                                        <div class="text-nowrap">{{ $printer->support_phone ?? '--' }}</div>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-end">
                                            <a href="{{ route('admin.printers.show', $printer) }}" class="btn btn-sm btn-light">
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
