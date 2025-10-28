@extends('layouts.admin')
@section('content')

@section('title', 'Manage Home Content | Team Work Packages')
<div class="mb-4">
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="#"><i class="bi bi-globe2 small me-2"></i>CMS</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Update</li>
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
@php
$content = $manageHomePageContent->first();
@endphp
<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="mb-4"><i class="bi bi-house-door me-2"></i>
            </i>Home Page
        </h2>
        <form method="POST" action="{{ route('cms.home.update') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" value="{{ $content?->id }}">
            {{-- Banner Section --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h3 class="mb-0"><i class="bi bi-image me-1"></i> Banner Section</h3>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="bi bi-type me-1"></i>
                            Heading
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-pencil-square"></i></span>
                            <input type="text" name="banner_section_heading" class="form-control"
                                value="{{ old('banner_section_heading', $content?->banner_section_heading) }}"
                                placeholder="Enter heading">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="bi bi-card-text me-1"></i>
                            Content
                        </label>
                        <textarea id="banner_section_content" name="banner_section_content" class="form-control ckeditor">
                        {{ old('banner_section_content', $content?->banner_section_content) }}
                        </textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="bi bi-image-fill me-1"></i>Side Square Image
                        </label>

                        <div class="border rounded-3 p-3 shadow-sm d-flex align-items-center gap-3 bg-light">
                            <i class="bi bi-image fs-4 text-secondary"></i>
                            <input type="file" name="banner_side_square_image"
                                class="form-control border-0 bg-transparent shadow-none p-0">
                        </div>

                        <div class="form-text">Recommended size: 922px × 922px</div>

                        @if ($content?->banner_side_square_image)
                        <div class="mt-3">
                            <img src="{{ asset($content->banner_side_square_image) }}" alt="Current Image"
                                class="img-fluid img-thumbnail" style="max-width: 50%; height: auto;">
                        </div>
                        @endif
                    </div>

                </div>
            </div>
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h3 class="mb-0"><i class="bi bi-info-circle-fill me-1"></i> About Us Section</h3>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold"><i class="bi bi-type me-1"></i>
                            Heading</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-pencil-square"></i></span>
                            <input type="text" name="about_us_section_heading" class="form-control"
                                value="{{ old('about_us_section_heading', $content?->about_us_section_heading) }}"
                                placeholder="Enter heading">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold"><i class="bi bi-card-text me-1"></i>
                            Content</label>
                        <textarea name="about_us_section_content" class="form-control ckeditor">
                        {{ old('about_us_section_content', $content?->about_us_section_content) }}
                        </textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="bi bi-image-fill me-1"></i>Image
                        </label>

                        <div class="border rounded-3 p-3 shadow-sm d-flex align-items-center gap-3 bg-light">
                            <i class="bi bi-image fs-4 text-secondary"></i>
                            <input type="file" name="about_us_section_image"
                                class="form-control border-0 bg-transparent shadow-none p-0">
                        </div>

                        <div class="form-text">Recommended size: 600px × 300px</div>

                        @if ($content?->about_us_section_image)
                        <div class="mt-3">
                            <img src="{{ asset($content->about_us_section_image) }}" alt="Current Image"
                                class="img-fluid img-thumbnail" style="max-width: 50%; height: auto;">
                        </div>
                        @endif
                    </div>

                </div>
            </div>
            {{-- Why Us Section --}}
            <div class="card shadow-sm mt-4">
                <div class="card-body">
                    <h3 class="mb-3 border-bottom pb-2"><i class="bi bi-question-circle-fill me-1"></i> Why Us Section</h3>
                    <div class="mb-3">
                        <label class="form-label fw-bold"><i class="bi bi-type me-1"></i> Heading</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-pencil-square"></i></span>
                            <input type="text" name="why_us_section_heading" class="form-control" value="{{ old('why_us_section_heading', $content?->why_us_section_heading) }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold"><i class="bi bi-card-text me-1"></i> Content</label>
                        <textarea name="why_us_section_content" class="form-control ckeditor">{{ old('why_us_section_content', $content?->why_us_section_content) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="bi bi-image-fill me-1"></i> Image
                        </label>

                        <div class="border rounded-3 p-3 shadow-sm d-flex align-items-center gap-3 bg-light">
                            <i class="bi bi-image fs-4 text-secondary"></i>
                            <input type="file" name="why_us_section_image" class="form-control border-0 bg-transparent shadow-none p-0">
                        </div>

                        <div class="form-text">Recommended size: 1600px × 1194px</div>

                        @if ($content?->why_us_section_image)
                        <div class="mt-3">
                            <img src="{{ asset($content->why_us_section_image) }}" alt="Current Image"
                                class="img-fluid img-thumbnail" style="max-width: 50%; height: auto;">
                        </div>
                        @endif
                    </div>

                </div>
            </div>
            {{-- Our Services Section --}}
            <div class="card shadow-sm mt-4">
                <div class="card-body">
                    <h3 class="mb-3 border-bottom pb-2"><i class="bi bi-gear-fill me-1"></i> Our Services Section</h3>
                    <div class="mb-3">
                        <label class="form-label fw-bold"><i class="bi bi-type me-1"></i> Heading</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-pencil-square"></i></span>
                            <input type="text" name="our_service_section_heading" class="form-control" value="{{ old('our_service_section_heading', $content?->our_service_section_heading) }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold"><i class="bi bi-card-text me-1"></i> Content</label>
                        <textarea name="our_service_section_content" class="form-control ckeditor">{{ old('our_service_section_content', $content?->our_service_section_content) }}</textarea>
                    </div>
                </div>
            </div>
            {{-- Action Buttons --}}
            <div class="text-end mt-4">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check-circle me-1"></i> Update Content
                </button>
                <a href="{{ url()->previous() }}" class="btn btn-outline-secondary ms-2">
                    <i class="bi bi-x-circle me-1"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
{{-- CKEditor Script --}}

@push('js')
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const textareas = document.querySelectorAll("textarea");
        textareas.forEach(textarea => {
            ClassicEditor
                .create(textarea, {
                    removePlugins: [
                        'ImageUpload',
                        'MediaEmbed',
                        'CKFinder',
                        'EasyImage',
                        'ImageInsert'
                    ],
                    toolbar: [
                        'heading', '|',
                        'bold', 'italic', 'underline', '|',
                        'bulletedList', 'numberedList', '|',
                        'link', 'blockQuote', 'insertTable', '|',
                        'undo', 'redo'
                    ]
                })
                .catch(error => {
                    console.error(error);
                });
        });
    });
</script>
@endpush