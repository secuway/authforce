@extends('layouts.main', ['title' => 'Wachtwoorden'])

@section('content')

    <div class="row">
        <div class="col-12">

            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <span>
                        Wachtwoorden voor: <strong class="small ms-1">{{ $foundAddress }}</strong>
                    </span>
                    <a href="{{ route('admin.password-sets') }}" class="btn btn-sm btn-light">
                        <i class="fa-duotone fa-solid fa-arrow-left"></i>
                    </a>
                </div>

                <div class="card-body">
                    <ul class="list-group">
                        @foreach($rules as $rule)

                            @if ($rule->type == 'category')
                                <li class="list-group-item" data-type="{{ $rule->type }}" data-value="{{ $rule->value }}" data-id="{{ $rule->id }}">
                                    <i class="fa-duotone fa-solid fa-folder me-2"></i> <strong>{{ $rule->value }}</strong>
                                </li>
                            @else
                                <li class="list-group-item copy-pointer" data-type="{{ $rule->type }}" data-value="{{ $rule->value }}" data-copy="{{ $rule->password }}" data-id="{{ $rule->id }}">
                                    <i class="fa-duotone fa-solid fa-clipboard-list-check me-2 ms-2"></i> {{ $rule->value }} <span class="badge bg-primary rounded-pill password-display">{{ $rule->password }}</span>
                                </li>
                            @endif

                        @endforeach
                    </ul>
                </div>

            </div>

        </div>
    </div>

@endsection
