@extends('layouts.admin')

@section('title')
    Trusted Brands | Team Work Packages
@endsection

@section('css')
<style>
    .delete-btn {
        width: 100%;
        background: transparent;
        border: transparent;
        text-align: left;
        padding: 0px;
    }
</style>
@endsection

@section('content')

<div class="mb-4">
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="#"><i class="bi bi-globe2 small me-2"></i> Dashboard</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Trusted Brands</li>
        </ol>
    </nav>
</div>

<a href="{{ route('brands.create') }}" class="btn btn-primary btn-icon my-2">
    <i class="bi bi-plus-circle"></i> Create
</a>

<div class="card">
    <div class="card-body">
        <div class="d-md-flex gap-4 align-items-center">
            <div class="d-none d-md-flex">All Brands</div>
            <div class="d-md-flex gap-4 align-items-center">
                <form class="mb-3 mb-md-0">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <select class="form-select" id="sortOrder">
                                <option value="desc" @if(request('sort') == 'desc') selected @endif>Desc</option>
                                <option value="asc" @if(request('sort') == 'asc') selected @endif>Asc</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" id="recordsPerPage">
                                <option value="10" @if(request('records') == 10) selected @endif>10</option>
                                <option value="20" @if(request('records') == 20) selected @endif>20</option>
                                <option value="30" @if(request('records') == 30) selected @endif>30</option>
                                <option value="40" @if(request('records') == 40) selected @endif>40</option>
                                <option value="50" @if(request('records') == 50) selected @endif>50</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group">
                                <input type="text" class="form-control" id="searchInput" placeholder="Search by Name">
                                <button class="btn btn-outline-light" type="button">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="table-responsive mt-3">
    <table class="table table-custom table-lg mb-0" id="brandsTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Image</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($brands as $brand)
            <tr class="main-table-row">
                <td>{{ $brand->id }}</td>
                <td>{{ Str::limit($brand->name, 30) }}</td>
                <td>
                    @if($brand->image)
                        <img class="img-thumbnail" src="{{ asset($brand->image) }}" alt="brand image" style="width: 60px; height: 60px; object-fit: cover;">
                    @endif
                </td>
                <td class="text-end">
                    <div class="d-flex">
                        <div class="dropdown ms-auto">
                            <a href="#" data-bs-toggle="dropdown" class="btn btn-floating" aria-haspopup="true" aria-expanded="false">
                                <i class="bi bi-three-dots"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a href="{{ route('brands.edit', $brand->id) }}" class="dropdown-item">Edit</a>
                                <form action="{{ route('brands.destroy', $brand->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this brand?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="dropdown-item" type="submit">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $brands->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}

@endsection

@push('js')
<script>
    $(document).ready(function () {
        $('#recordsPerPage').on('change', function () {
            updateUrl();
        });

        $('#sortOrder').on('change', function () {
            updateUrl();
        });

        function updateUrl() {
            let recordsPerPage = $('#recordsPerPage').val();
            let sortOption = $('#sortOrder').val();
            window.location.href = "{{ route('brands.index') }}?page=1&records=" + recordsPerPage + "&sort=" + sortOption;
        }

        $('#searchInput').on('input', function () {
            let searchText = $(this).val().toLowerCase();
            $('#brandsTable tbody tr.main-table-row').each(function () {
                let nameColumn = $(this).find('td:nth-child(2)').text().toLowerCase();
                $(this).toggle(nameColumn.includes(searchText));
            });
        });
    });
</script>
@endpush
