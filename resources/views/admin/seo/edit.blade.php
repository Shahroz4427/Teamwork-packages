@extends('layouts.admin')

@section('title', 'Edit SEO Tag | Team Work Packages')



@section('content')

    <div class="mb-4">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="#"><i class="bi bi-globe2 small me-2"></i> Dashboard</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('seo.index') }}">Manage SEO Tags</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Update</li>
            </ol>
        </nav>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('seo.update', $seo->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="page" class="form-label">Page</label>
                    <select class="form-select" id="page" name="page" required>
                        <option value="">-- Select Page --</option>
                        <option value="home" {{ (old('page', $seo->page) == 'home') ? 'selected' : '' }}>Home</option>
                        <option value="about" {{ (old('page', $seo->page) == 'about') ? 'selected' : '' }}>About</option>
                        <option value="contact" {{ (old('page', $seo->page) == 'contact') ? 'selected' : '' }}>Contact</option>

                        @foreach($services as $service)
                            <option value="{{ $service->name }}" {{ (old('page', $seo->page) == $service->name) ? 'selected' : '' }}>
                                {{ $service->name }}
                            </option>
                        @endforeach

                        <option value="career" {{ (old('page', $seo->page) == 'career') ? 'selected' : '' }}>Career</option>
                    </select>
                </div>


                <div class="mb-3">
                    <label for="title" class="form-label">SEO Title</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $seo->title) }}" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Meta Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $seo->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="keywords" class="form-label">Meta Keywords</label>
                    <textarea class="form-control" id="keywords" name="keywords" rows="2">{{ old('keywords', $seo->keywords) }}</textarea>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Update</button>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary ms-2">Cancel</a>
                </div>
            </form>
        </div>
    </div>

@endsection
