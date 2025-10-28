@extends('layouts.admin')

@section('title', 'Manage About Content | Team Work Packages')
@section('content')
<div class="mb-4">
   <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
      <ol class="breadcrumb">
         <li class="breadcrumb-item">
            <a href="#"><i class="bi bi-globe2 small me-2"></i>CMS</a>
         </li>
         <li class="breadcrumb-item active" aria-current="page">Update About Content</li>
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
$content = $manageAboutPageContent->first();
@endphp
<div class="card">
   <div class="card-body">
      <h2 class="mb-4">
         <i class="bi bi-person-lines-fill me-2"></i>About Page
      </h2>
      <form method="POST" action="{{ route('cms.about.update') }}" enctype="multipart/form-data">
         @csrf
         <input type="hidden" name="id" value="{{ $content?->id }}">
         <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
               <h3 class="mb-0"><i class="bi bi-journal-bookmark-fill me-1"></i>Our Story Section</h3>
            </div>
            <div class="card-body">
               <div class="mb-3">
                  <label class="form-label fw-bold"><i class="bi bi-type me-1"></i> Heading</label>
                  <div class="input-group">
                     <span class="input-group-text"><i class="bi bi-pencil-square"></i></span>
                     <input type="text" class="form-control" name="our_story_section_heading"
                        value="{{ old('our_story_section_heading', $content?->our_story_section_heading) }}" placeholder="Enter heading">
                  </div>
               </div>
               <div class="mb-3">
                  <label class="form-label fw-bold"><i class="bi bi-card-text me-1"></i> Content</label>
                  <textarea class="form-control" name="our_story_section_content" rows="4">{{ old('our_story_section_content', $content?->our_story_section_content) }}</textarea>
               </div>
               <div class="row">
                  <div class="col-md-12 mb-4">
                     <label class="form-label fw-bold">
                        <i class="bi bi-image me-1"></i> Square Image
                     </label>

                     <div class="border rounded-3 p-3 shadow-sm d-flex align-items-center gap-3 bg-light">
                        <i class="bi bi-image fs-4 text-secondary"></i>
                        <input type="file" class="form-control border-0 bg-transparent shadow-none p-0" name="our_story_section_square_image">
                     </div>

                     <div class="form-text">Recommended size: 860px × 573px</div>

                     @if ($content?->our_story_section_square_image)
                     <div class="mt-3">
                        <img src="{{ asset($content->our_story_section_square_image) }}"
                           class="img-fluid img-thumbnail" style="max-width: 50%; height: auto;">
                     </div>
                     @endif
                  </div>

                  <div class="col-md-12 mb-4">
                     <label class="form-label fw-bold">
                        <i class="bi bi-image me-1"></i> Rectangular Image
                     </label>

                     <div class="border rounded-3 p-3 shadow-sm d-flex align-items-center gap-3 bg-light">
                        <i class="bi bi-image fs-4 text-secondary"></i>
                        <input type="file" class="form-control border-0 bg-transparent shadow-none p-0" name="our_story_section_rectangular_image">
                     </div>

                     <div class="form-text">Recommended size: 1280px × 1920px</div>

                     @if ($content?->our_story_section_rectangular_image)
                     <div class="mt-3">
                        <img src="{{ asset($content->our_story_section_rectangular_image) }}"
                           class="img-fluid img-thumbnail" style="max-width: 50%; height: auto;">
                     </div>
                     @endif
                  </div>

               </div>
            </div>
         </div>
         <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
               <h3 class="mb-0"><i class="bi bi-gear-fill me-1"></i>What We Do Section</h3>

            </div>
            <div class="card-body">
               <div class="mb-3">
                  <label class="form-label fw-bold"><i class="bi bi-type me-1"></i> Heading</label>
                  <div class="input-group">
                     <span class="input-group-text"><i class="bi bi-pencil-square"></i></span>
                     <input type="text" class="form-control" name="what_we_do_section_heading"
                        value="{{ old('what_we_do_section_heading', $content?->what_we_do_section_heading) }}" placeholder="Enter heading">
                  </div>
               </div>
               <div class="mb-3">
                  <label class="form-label fw-bold"><i class="bi bi-card-text me-1"></i> Content</label>
                  <textarea class="form-control" name="what_we_do_section_content" rows="4">{{ old('what_we_do_section_content', $content?->what_we_do_section_content) }}</textarea>
               </div>
               <div class="col-md-12 mb-4">
                  <label class="form-label fw-bold">
                     <i class="bi bi-image me-1"></i>Image
                  </label>

                  <div class="border rounded-3 p-3 shadow-sm d-flex align-items-center gap-3 bg-light">
                     <i class="bi bi-image fs-4 text-secondary"></i>
                     <input type="file" class="form-control border-0 bg-transparent shadow-none p-0" name="what_we_do_section_image">
                  </div>

                  <div class="form-text">Recommended size: 1920px × 1280px</div>

                  @if ($content?->what_we_do_section_image)
                  <div class="mt-3">
                     <img src="{{ asset($content->what_we_do_section_image) }}"
                        class="img-fluid img-thumbnail" style="max-width: 50%; height: auto;">
                  </div>
                  @endif
               </div>
            </div>
         </div>
         <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
               <h3 class="mb-0"><i class="bi bi-patch-check-fill me-1"></i>Why Us Section</h3>
            </div>
            <div class="card-body">
               <div class="mb-3">
                  <label class="form-label "><i class="bi bi-type me-1"></i> Heading</label>
                  <div class="input-group">
                     <span class="input-group-text"><i class="bi bi-pencil-square"></i></span>
                     <input type="text" class="form-control" name="why_us_section_heading"
                        value="{{ old('why_us_section_heading', $content?->why_us_section_heading) }}" placeholder="Enter heading">
                  </div>
               </div>
               <div class="mb-3">
                  <label class="form-label"><i class="bi bi-card-text me-1"></i> Content</label>
                  <textarea class="form-control" name="why_us_section_content" rows="4">{{ old('why_us_section_content', $content?->why_us_section_content) }}</textarea>
               </div>
               <div class="col-md-12 mb-4">
                  <label class="form-label fw-bold">
                     <i class="bi bi-image me-1"></i>Image
                  </label>

                  <div class="border rounded-3 p-3 shadow-sm d-flex align-items-center gap-3 bg-light">
                     <i class="bi bi-image fs-4 text-secondary"></i>
                     <input type="file" class="form-control border-0 bg-transparent shadow-none p-0" name="why_us_section_image">
                  </div>

                  <div class="form-text">Recommended size: 1383px × 922px</div>

                  @if ($content?->why_us_section_image)
                  <div class="mt-3">
                     <img src="{{ asset($content->why_us_section_image) }}"
                        class="img-fluid img-thumbnail" style="max-width: 50%; height: auto;">
                  </div>
                  @endif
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