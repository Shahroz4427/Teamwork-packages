@extends('layouts.admin')

@section('title')
Edit Testimonial | Team Work Packages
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
                <a href="{{ route('testimonials.index') }}">Manage Testimonials</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Update</li>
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
        <form action="{{ route('testimonials.update', $testimonial->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Client Name</label>
                <input type="text" class="form-control" id="name" name="name"
                    value="{{ old('name', $testimonial->name) }}" required>
            </div>

            <div class="mb-3">
                <label for="designation" class="form-label">Designation </label>
                <input type="text" class="form-control" id="designation" name="designation"
                    value="{{ old('designation', $testimonial->designation) }}">
            </div>

            <div class="mb-3">
                <label for="message" class="form-label">Message</label>
                <textarea class="form-control" id="message" name="message" rows="4"
                    required>{{ old('message', $testimonial->message) }}</textarea>
            </div>

            <div class="mb-3">
                <label for="rating" class="form-label">Rating</label>
                <select class="form-select" id="rating" name="rating" required>
                    <option value="">Select Rating</option>
                    @for ($i = 5; $i >= 1; $i--)
                    <option value="{{ $i }}" {{ old('rating', $testimonial->rating) == $i ? 'selected' : '' }}>
                        {{ str_repeat('★', $i) . str_repeat('☆', 5 - $i) }} ({{ $i }}/5)
                    </option>
                    @endfor
                </select>
            </div>


            <div class="mb-3">
                <label for="profile_picture" class="form-label">Profile Picture </label>
                <input type="file" class="form-control" id="profile_picture" name="profile_picture" accept="image/*">
                <div class="form-text">Recommended size: 150px × 150px</div>
                @if ($testimonial->profile_picture)
                <div class="mt-2">
                    <img src="{{ asset($testimonial->profile_picture) }}" alt="Current Picture"
                        style="width: 80px; height: 80px; object-fit: cover;" class="img-thumbnail">
                </div>
                @endif
                
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>

        </form>
    </div>
</div>
@endsection