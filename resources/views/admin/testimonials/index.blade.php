@extends('layouts.admin')
@section('content')
@section('title')
Testimonials | Team Work Packages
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

<div class="mb-4">
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="#">
                    <i class="bi bi-globe2 small me-2"></i> Dashboard
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Manage Testimonials</li>
        </ol>
    </nav>
</div>
@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
<a href="{{ route('testimonials.create') }}" class="btn btn-primary btn-icon my-2">
    <i class="bi bi-plus-circle"></i> Create
</a>

<div class="card">
    <div class="card-body">
        <div class="d-md-flex gap-4 align-items-center">
            <div class="d-none d-md-flex">All Testimonials</div>
            <div class="d-md-flex gap-4 align-items-center">
                <form class="mb-3 mb-md-0">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <select class="form-select" id="sortOrder">
                                <option value="desc" @if($sortOrder=='desc' ) selected @endif>Desc</option>
                                <option value="asc" @if($sortOrder=='asc' ) selected @endif>Asc</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" id="recordsPerPage">
                                <option value="10">10</option>
                                <option value="20">20</option>
                                <option value="30">30</option>
                                <option value="40">40</option>
                                <option value="50">50</option>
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
    <table class="table table-custom table-lg mb-0" id="orders">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Message</th>
                <th>Rating</th>
                <th>Image</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($testimonials as $testimonial)
            <tr class="main-table-row">
                <td>{{ $testimonial->id }}</td>
                <td>{{ Str::limit($testimonial->name, 30) }}</td>
                <td>{{ Str::limit($testimonial->message, 40) }}</td>
                <td>{{ $testimonial->rating }}</td>
                <td>
                    @if($testimonial->profile_picture)
                    <img class="img-thumbnail" src="{{ asset($testimonial->profile_picture) }}" alt="profile"
                        style="width: 60px; height: 60px; object-fit: cover;">
                    @endif
                </td>
                <td class="text-end">
                    <div class="d-flex">
                        <div class="dropdown ms-auto">
                            <a href="#" data-bs-toggle="dropdown" class="btn btn-floating" aria-haspopup="true"
                                aria-expanded="false">
                                <i class="bi bi-three-dots"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a href="{{ route('testimonials.edit', $testimonial->id) }}"
                                    class="dropdown-item">Edit</a>
                                <form action="{{ route('testimonials.destroy', $testimonial->id) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this testimonial?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="delete-btn" type="submit">
                                        <a class="dropdown-item">Delete</a>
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

{{ $testimonials->links('vendor.pagination.bootstrap-5') }}

@endsection

@push('js')
<script>
$(document).ready(function() {
    $('#recordsPerPage, #sortOrder').on('change', function() {
        updateUrl();
    });

    function updateUrl() {
        let recordsPerPage = $('#recordsPerPage').val();
        let sortOption = $('#sortOrder').val();
        window.location.href = "{{ route('testimonials.index') }}?page=1&records=" + recordsPerPage + "&sort=" +
            sortOption;
    }

    $('#searchInput').on('input', function() {
        let searchText = $(this).val().toLowerCase();
        $('#orders tbody tr.main-table-row').each(function() {
            let nameColumn = $(this).find('td:nth-child(2)').text().toLowerCase();
            $(this).toggle(nameColumn.includes(searchText));
        });
    });

});
</script>

@endpush