@extends('layouts.admin')

@section('title', 'Manage Contact Page Content')
@section('content')
<div class="mb-4">
   <nav aria-label="breadcrumb" style="--bs-breadcrumb-divider: '>'; ">
      <ol class="breadcrumb">
         <li class="breadcrumb-item">
            <a href="#"><i class="bi bi-globe2 me-2 small"></i>CMS</a>
         </li>
         <li class="breadcrumb-item active" aria-current="page">Contact Page</li>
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
   <form method="POST" action="{{ route('cms.contact.update') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" value="{{ $contactContent?->id }}">
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h3 class="mb-0"><i class="bi bi-telephone me-2"></i>Contact Us Section</h3>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label fw-bold"><i class="bi bi-type me-1"></i>Heading</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-type"></i></span>
                    <input type="text" name="contact_us_section_heading" class="form-control"
                        value="{{ old('contact_us_section_heading', $contactContent?->contact_us_section_heading) }}">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold"><i class="bi bi-card-text me-1"></i>Content</label>
                <textarea name="contact_us_section_content" class="form-control ckeditor" rows="4">{{ old('contact_us_section_content', $contactContent?->contact_us_section_content) }}</textarea>
            </div>
        </div>
    </div>
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h3 class="mb-0"><i class="bi bi-ui-checks-grid me-2"></i>Contact Form Section</h3>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label fw-bold"><i class="bi bi-type me-1"></i>Heading</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-type"></i></span>
                    <input type="text" name="contact_form_heading" class="form-control"
                        value="{{ old('contact_form_heading', $contactContent?->contact_form_heading) }}">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold"><i class="bi bi-journal-text me-1"></i>Content</label>
                <textarea name="contact_form_content" class="form-control ckeditor" rows="4">{{ old('contact_form_content', $contactContent?->contact_form_content) }}</textarea>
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
    document.addEventListener("DOMContentLoaded", function () {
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
