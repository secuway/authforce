@extends('layouts.main', ['title' => 'Bitdefender instellingen'])

@section('content')

    <div class="row">

        <div class="col-12">

            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <span>
                        Bitdefender instellingen Events <span class="small ms-1">Aanpassen</span>
                    </span>
                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-light">
                        <i class="fa-duotone fa-solid fa-arrow-left"></i>
                    </a>
                </div>

                @php

                    $selected = collect(old('events', $selectedEvents ?? []))
                        ->map(fn($k) => (string)$k)
                        ->all();
                @endphp

                <form method="POST" class="needs-validation" action="{{ route('admin.bitdefender.update') }}" novalidate>
                    @csrf

                    <div class="card-body">

                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="form-check m-0">
                                <input class="form-check-input" type="checkbox" id="toggle-all">
                                <label class="form-check-label" for="toggle-all">Selecteer alles</label>
                            </div>
                            <div class="ms-auto" style="max-width: 320px;">
                                <input type="search" id="event-filter" class="form-control form-control-sm" placeholder="Zoeken in events…">
                            </div>
                        </div>

                        <div class="mb-4 border rounded">
                            <div class="px-3 py-2 bg-light border-bottom text-uppercase small fw-semibold">
                                Status
                            </div>

                            <div class="p-3 bg-white">

                                <div class="mb-3">
                                    <label for="event-status" class="form-label">Event Status</label>
                                    <select class="form-select" id="event-status" name="push_status">
                                        <option value="1" @selected(old('push_status', $pushStatus ?? '') === '1')>Ingeschakeld</option>
                                        <option value="0" @selected(old('push_status', $pushStatus ?? '') === '0')>Uitgeschakeld</option>
                                    </select>
                                </div>

                            </div>
                        </div>





                        @foreach ($eventsByCategory as $category => $items)
                            <div class="mb-4 border rounded">
                                <div class="px-3 py-2 bg-light border-bottom text-uppercase small fw-semibold">
                                    {{ $category }}
                                </div>
                                <div class="p-3 bg-white">
                                    <div class="row gy-3">
                                        @foreach ($items as $i => $item)
                                            @php
                                                $id = $item->key.'_'.$i;
                                                $isChecked = in_array($item->key, $selected, true);
                                            @endphp
                                            <div class="col-12 col-md-6 event-row">
                                                <div class="form-check">
                                                    <input
                                                        class="form-check-input event-checkbox"
                                                        type="checkbox"
                                                        value="{{ $item['key'] }}"
                                                        id="{{ $id }}"
                                                        name="events[]"
                                                        @checked($isChecked)
                                                    >
                                                    <label class="form-check-label fw-semibold" for="{{ $id }}">
                                                        {{ $item['label'] }}
                                                        <span class="text-muted small ms-1">({{ $item['key'] }})</span>
                                                    </label>
                                                </div>
                                                <div class="form-text mt-1 event-desc">
                                                    {{ $item['desc'] }}
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <input type="hidden" name="events_present" value="1">

                    </div>

                    <div class="card-footer text-end">
                        <button type="submit" class="btn btn-primary">Opslaan</button>
                        @if ($selected && count($selected) > 0)
                            <a href="{{ route('admin.bitdefender.register') }}" class="btn btn-warning text-white ms-2">
                                Registrereren
                            </a>
                        @endif
                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection
