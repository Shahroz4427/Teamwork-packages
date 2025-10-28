@extends('layouts.admin')
@section('content')

@section('title')
Banners | Team Work Packages
@endsection
    <div class="mb-4">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="#">
                        <i class="bi bi-globe2 small me-2"></i>Dashboard
                    </a>
                </li>
                <li class="breadcrumb-item" aria-current="page">
                    <a class="breadcrumb-item active" href="/banners"> Banner Images </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Create</li>
            </ol>
        </nav>
    </div>
    <div class="card">
        <div class="card-body">
            <form method="post" enctype="multipart/form-data" action="{{ route('banner.create') }}">
                @csrf
                <div class="mb-3">
                    <label for="page_name" class="form-label">Page Name</label>
                    <select class="form-select" name="page_name" id="page_name">
                        <option value="" selected disabled>Page Name</option>
                        <option value="home">Home</option>
                        <option value="about">About</option>
                        <option value="careers">Careers</option>
                        <option value="contact">Contact</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="banner_image" class="form-label">Banner Image</label>
                    <input class="form-control" type="file" name="banner_image" id="banner_image">
                    <div class="form-text">Recommended size: 2000px × 1500px</div>
                </div>
                @error('banner_image')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Add Banner</button>
                </div>
            </form>
        </div>
    </div>
@endsection
