@extends('layouts.admin')

@section('title', 'Manage Tags | Team Work Packages')

@section('content')



   
    <div class="mb-4">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="#">
                        <i class="bi bi-globe2 small me-2"></i> Globals
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Manage Tags</li>
            </ol>
        </nav>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <a href="{{ route('tags.create') }}" class="btn btn-primary btn-icon my-2 mb-3">
        <i class="bi bi-plus-circle"></i> Create
    </a>

    <div class="card">
        <div class="card-body">
            <div class="d-md-flex gap-4 align-items-center">
                <div class="d-none d-md-flex">All Tags</div>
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

    <div class="table-responsive">
        <table class="table table-custom table-lg mb-0" id="tags">
            <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($tags as $tag)
                <tr class="main-table-row">
                    <td>{{ $tag->id }}</td>
                    <td>{{ Str::limit($tag->name, 30) }}</td>
                    <td class="text-end">
                        <div class="d-flex">
                            <div class="dropdown ms-auto">
                                <a href="#" data-bs-toggle="dropdown" class="btn btn-floating" aria-haspopup="true" aria-expanded="false">
                                    <i class="bi bi-three-dots"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a href="{{ route('tags.edit', $tag->id) }}" class="dropdown-item">Edit</a>
                                    <form action="{{ route('tags.destroy', $tag->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this tag?');">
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

    {{ $tags->links('vendor.pagination.bootstrap-5') }}

@endsection

@push('js')
    <script>
        $(document).ready(function () {
            // Handle records per page and sort order change
            $('#recordsPerPage, #sortOrder').on('change', function () {
                updateUrl();
            });

            function updateUrl() {
                let recordsPerPage = $('#recordsPerPage').val();
                let sortOption = $('#sortOrder').val();
                window.location.href = "{{ route('tags.index') }}?page=1&records=" + recordsPerPage + "&sort=" + sortOption;
            }

            // Search filter
            $('#searchInput').on('input', function () {
                let searchText = $(this).val().toLowerCase();
                $('#tags tbody tr.main-table-row').each(function () {
                    let nameColumn = $(this).find('td:nth-child(2)').text().toLowerCase();
                    $(this).toggle(nameColumn.includes(searchText));
                });
            });
        });
    </script>
@endpush
