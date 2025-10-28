@extends('layouts.admin')

@section('title')
    Add SEO Tag | Team Work Packages
@endsection



@section('content')
    <div class="mb-4">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="#">
                        <i class="bi bi-globe2 small me-2"></i> Dashboard
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('seo.index') }}">Manage SEO Tags</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Create</li>
            </ol>
        </nav>
    </div>

    @if ($errors->any())
        <div style="color: #e70619; background-color: #ffffff; border-color: #f10e25;" class="alert">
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
            <form action="{{ route('seo.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="page" class="form-label">Page</label>
                    <select class="form-select" id="page" name="page" required>
                        <option value="">-- Select Page --</option>
                        <option value="Home" {{ old('page') == 'home' ? 'selected' : '' }}>Home</option>
                        <option value="About" {{ old('page') == 'about' ? 'selected' : '' }}>About</option>
                        <option value="Contact" {{ old('page') == 'contact' ? 'selected' : '' }}>Contact</option>
                        @foreach($services as $service)
                            <option value="{{ $service->name }}" {{ old('page') == $service->name ? 'selected' : '' }}>
                                {{ $service->name }}
                            </option>
                        @endforeach
                        <option value="Career" {{ old('page') == 'career' ? 'selected' : '' }}>Career</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="title" class="form-label">Meta Title</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Meta Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4" required>{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="keywords" class="form-label">Meta Keywords</label>
                    <input type="text" class="form-control" id="keywords" name="keywords" value="{{ old('keywords') }}" required>
                    <small class="text-muted">Separate keywords with commas (e.g., web design, development, SEO)</small>
                </div>


                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Create</button>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary ms-2">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
