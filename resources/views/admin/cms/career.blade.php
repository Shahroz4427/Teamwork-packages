@extends('layouts.admin')

@section('title', 'Manage Career Content')
@section('content')
<div class="mb-4">
    <nav aria-label="breadcrumb" style="--bs-breadcrumb-divider: '>';">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#"><i class="bi bi-globe2 me-2 small"></i>CMS</a></li>
            <li class="breadcrumb-item active" aria-current="page">Career Page</li>
        </ol>
    </nav>
</div>
@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
<div class="card">
    <div class="card-body">
        <h2 class="mb-4">
            <i class="bi bi-building me-2"></i>Career Page
        </h2>
        <form method="POST" action="{{ route('cms.career.update') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" value="{{ $careerContent?->id }}">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h3 class="mb-0"><i class="bi bi-briefcase-fill me-2"></i>Career Section</h3>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold"><i class="bi bi-type me-1"></i> Heading</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-pencil-square"></i></span>
                            <input type="text" name="career_section_heading" class="form-control"
                                value="{{ old('career_section_heading', $careerContent?->career_section_heading) }}" placeholder="Enter heading">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold"><i class="bi bi-card-text me-1"></i> Content</label>
                        <textarea name="career_section_content" class="form-control" rows="4">{{ old('career_section_content', $careerContent?->career_section_content) }}</textarea>
                    </div>
                </div>
            </div>
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h3 class="mb-0"><i class="bi bi-people-fill me-2"></i>Work With Us Section</h3>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold"><i class="bi bi-type me-1"></i> Heading</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-pencil-square"></i></span>
                            <input type="text" name="work_with_us_heading" class="form-control"
                                value="{{ old('work_with_us_heading', $careerContent?->work_with_us_heading) }}" placeholder="Enter heading">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold"><i class="bi bi-card-text me-1"></i> Content</label>
                        <textarea name="work_with_us_content" class="form-control" rows="4">{{ old('work_with_us_content', $careerContent?->work_with_us_content) }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="bi bi-image me-1"></i> Image
                        </label>

                        <div class="border rounded-3 p-3 shadow-sm d-flex align-items-center gap-3 bg-light">
                            <i class="bi bi-image fs-4 text-secondary"></i>
                            <input type="file" name="work_with_us_image" class="form-control border-0 bg-transparent shadow-none p-0">
                        </div>

                        <div class="form-text">Recommended size: 700px × 525px</div>

                        @if ($careerContent?->work_with_us_image)
                        <div class="mt-3">
                            <img src="{{ asset($careerContent->work_with_us_image) }}"
                                class="img-fluid img-thumbnail" style="max-width: 50%; height: auto;">
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h3 class="mb-0"><i class="bi bi-pie-chart-fill me-1"></i>Percentage Units</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        @php
                        $fields = [
                        'work_with_us_environment_percentage' => ['label' => 'Environment (%)', 'icon' => 'bi-bar-chart'],
                        'work_with_us_activities_percentage' => ['label' => 'Activities (%)', 'icon' => 'bi-bar-chart-line'],
                        'work_with_us_facilities_percentage' => ['label' => 'Facilities (%)', 'icon' => 'bi-gear'],
                        ];
                        @endphp

                        @foreach ($fields as $name => $options)
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">
                                <i class="bi {{ $options['icon'] }} me-1"></i> {{ $options['label'] }}
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-percent"></i></span>
                                <input type="number" class="form-control" name="{{ $name }}"
                                    value="{{ old($name, $careerContent?->$name) }}">
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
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