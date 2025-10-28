@extends('layouts.admin')

@section('content')

@section('title')
Banners | Team Work Packages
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
<div class="mb-4">
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="#">
                    <i class="bi bi-globe2 small me-2"></i> Dashboard
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Banner Images</li>
        </ol>
    </nav>
</div>
<a href="/banners/create" class="btn btn-primary btn-icon my-2">
    <i class="bi bi-plus-circle"></i>Create
</a>

<div class="table-responsive">
    <table class="table table-custom table-lg mb-0" id="orders">
        <thead>
            <tr>
                <th>ID</th>
                <th>Page Name</th>
                <th>Banner Image</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($bannerImages as $bannerImage)
            <tr>
                <td>
                    <a href="#">#{{ $bannerImage->id }}</a>
                </td>
                <td>{{ $bannerImage->page_name }}</td>
                <td><img class="img-thumbnail banner-image-list-view" src="{{ asset('admin_panel/services/banner-images/' . $bannerImage->banner_image) }}" width="80" height="80" alt="image"></td>
                <td class="text-end">
                    <div class="d-flex">
                        <div class="dropdown ms-auto">
                            <a href="#" data-bs-toggle="dropdown"
                                class="btn btn-floating"
                                aria-haspopup="true" aria-expanded="false">
                                <i class="bi bi-three-dots"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a href="/banners/edit/{{ $bannerImage->id }}" class="dropdown-item">Edit</a>
                                <form method="post" action="{{ route('banner.delete') }}" id="deleteForm">
                                    @csrf
                                    <input type="hidden" name="delete_id" value="{{ $bannerImage->id }}" />
                                    <button class="delete-btn" type="submit" onclick="confirmDelete()">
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
@endsection()
@push('js')
<script>
    window.onsubmit = function(event) {
        var form = event.target;

        if (form.id === 'deleteForm') {
            var confirmation = confirm("Are you sure you want to delete?");

            if (!confirmation) {
                event.preventDefault(); 
            }
        }
    };
</script>
@endpush