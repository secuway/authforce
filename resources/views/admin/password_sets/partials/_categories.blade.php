<div class="card mb-4">

    <div class="card-header d-flex justify-content-between align-items-center bg-body-secondary text-black">
        <span>
            Categorieën
        </span>

        <div class="d-flex">

            <div class="dropdown ms-2">
                <button class="btn btn-secondary dropdown-toggle" type="button" data-coreui-toggle="dropdown" aria-expanded="false">
                    <i class="fa-duotone fa-solid fa-plus"></i>
                </button>
                <ul class="dropdown-menu">
                    <li>
                        <a class="dropdown-item" id="add_category" href="#">
                            <i class="fa-duotone fa-solid fa-folder me-2"></i> Categorie toevoegen
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" id="add_complexity" href="#">
                            <i class="fa-duotone fa-solid fa-clipboard-list-check me-2"></i> Complexiteit toevoegen
                        </a>
                    </li>
                </ul>
            </div>

        </div>

    </div>

    <div class="card-body">

        <ul id="nestedSortable" class="list-group">
            @foreach($set->listItems() as $listItem)
                <li class="list-group-item" data-type="{{ $listItem->type }}" data-value="{{ $listItem->value }}" data-id="{{ $listItem->id }}">
                    @if ($listItem->type == 'category')
                        <i class="fa-duotone fa-solid fa-folder me-2"></i> <strong>{{ $listItem->value }}</strong>
                    @else
                        <i class="fa-duotone fa-solid fa-clipboard-list-check me-2 ms-2"></i> Complexiteit : {{ $listItem->value }}
                    @endif
                </li>
            @endforeach
        </ul>

    </div>
</div>

<div class="modal fade" id="complexityModal" tabindex="-1" aria-labelledby="complexityModal" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="complexityModalLabel">Complexiteit Tevoegen</h5>
                <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label for="recipient-name" class="col-form-label">Complexiteit</label>
                        <select class="form-select" id="complexity" aria-label="Default select example">
                            <option selected>Selecteer</option>
                            @foreach($complexities as $complexity)
                                <option value="{{ $complexity->id }}">{{ $complexity->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">
                    Sluiten
                </button>
                <button type="button" class="btn btn-primary" id="save_complexity">
                    Toevoegen
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModal" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="categoryModalLabel">Categorie Tevoegen</h5>
                <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label for="recipient-name" class="col-form-label">Categorie</label>
                        <input type="text" class="form-control" id="category_name">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">
                    Sluiten
                </button>
                <button type="button" class="btn btn-primary" id="save_category">
                    Toevoegen
                </button>
            </div>
        </div>
    </div>
</div>

@section('styles')

    <link href="{{ asset('vendors/sortable/sortable.css') }}" rel="stylesheet">

@endsection

@section('scripts')

    <script src="{{ asset('vendors/sortable/sortable.min.js') }}"></script>
    <script src="{{ asset('js/sets/categories.js') }}"></script>

@endsection
