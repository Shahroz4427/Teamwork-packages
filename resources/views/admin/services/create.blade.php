@extends('layouts.admin')
@section('title', 'Create Service | Team Work Packages')

@section('content')
<div class="mb-4">
    <nav style="--bs-breadcrumb-divider: '>'" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="/services"><i class="bi bi-globe2 small me-2"></i>Manage Services</a>
            </li>
            <li class="breadcrumb-item">
                <a class="breadcrumb-item active" href="/services">Services</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Create</li>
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
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="mb-4"><i class="bi bi-plus-circle me-2"></i>Create Service</h4>
        <form method="POST" enctype="multipart/form-data" action="{{ route('service.store') }}">
            @csrf
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-card-text me-2"></i>Servicepage Details</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Service Name</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-pencil-square"></i></span>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                                    placeholder="Enter service name">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label"> Main Heading</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-type-h1"></i></span>
                                <input type="text" name="main_heading" class="form-control"
                                    value="{{ old('main_heading') }}" placeholder="Enter main heading">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Main Content</label>
                            <textarea id="main_content" name="main_content"
                                class="form-control">{{ old('main_content') }}</textarea>
                        </div>

                        <div class="col-md-12">
                            <label for="banner" class="form-label">Banner Image</label>
                            <div class="border rounded-3 p-3 shadow-sm d-flex align-items-center gap-3 bg-light">
                                <i class="bi bi-image fs-4 text-secondary"></i>
                                <input type="file" name="banner" id="banner"
                                    class="form-control border-0 bg-transparent shadow-none p-0">
                            </div>
                            <div class="form-text">Recommended size: 720px × 360px</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-images me-2"></i>
                        Homepage Service Card Details
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="home_page_image" class="form-label">Home Page Image</label>
                            <div class="border rounded-3 p-3 shadow-sm d-flex align-items-center gap-3 bg-light">
                                <i class="bi bi-house-door fs-4 text-secondary"></i>
                                <input type="file" name="home_page_image" id="home_page_image"
                                    class="form-control border-0 bg-transparent shadow-none p-0">
                            </div>
                            <div class="form-text">Recommended size: 1024px × 768px</div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Home Page Image Hover Text</label>
                            <textarea id="home_page_image_hover_text" name="home_page_image_hover_text"
                                class="form-control" rows="4"
                                placeholder="Enter hover text">{{ old('home_page_image_hover_text') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center bg-white">
                    <h5 class="mb-0"><i class="bi bi-layers me-2"></i>Sub Services</h5>
                    <button type="button" class="btn btn-primary" onclick="addSubService()">+ Add</button>
                </div>
                <div id="sub-services-wrapper">
                    @php $oldSubServices = old('sub_services', []); @endphp
                    @forelse ($oldSubServices as $i => $sub)
                        <div class="sub-service-group card border shadow-sm p-4 mb-4 position-relative" data-index="{{ $i }}">
                            <button type="button" class="btn-close position-absolute top-0 end-0 m-3"
                                onclick="removeSubService(this)" aria-label="Close"></button>
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label">Sub Service Name</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-card-heading"></i></span>
                                        <input type="text" name="sub_services[{{ $i }}][name]" class="form-control"
                                            value="{{ $sub['name'] ?? '' }}" placeholder="Enter sub-service name">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Image</label>
                                    <div class="border rounded-3 p-3 shadow-sm d-flex align-items-center gap-3 bg-light mb-2">
                                        <i class="bi bi-image fs-4 text-secondary"></i>
                                        <input type="file" name="sub_services[{{ $i }}][image]"
                                            class="form-control border-0 bg-transparent shadow-none p-0">
                                    </div>
                                    <div class="form-text">Recommended size: 643px × 360px</div>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Hover Text</label>
                                    <textarea name="sub_services[{{ $i }}][text_on_hover]" id="hover-editor-{{ $i }}" class="form-control"
                                        rows="4" placeholder="Enter hover text">{{ $sub['text_on_hover'] ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="sub-service-group card border shadow-sm p-4 mb-4 position-relative" data-index="0">
                            <button type="button" class="btn-close position-absolute top-0 end-0 m-3"
                                onclick="removeSubService(this)" aria-label="Close"></button>
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label">Sub Service Name</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-card-heading"></i></span>
                                        <input type="text" name="sub_services[0][name]" class="form-control"
                                            placeholder="Enter sub-service name">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Image</label>
                                    <div class="border rounded-3 p-3 shadow-sm d-flex align-items-center gap-3 bg-light mb-2">
                                        <i class="bi bi-image fs-4 text-secondary"></i>
                                        <input type="file" name="sub_services[0][image]"
                                            class="form-control border-0 bg-transparent shadow-none p-0">
                                    </div>
                                    <div class="form-text">Recommended size: 643px × 360px</div>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Hover Text</label>
                                    <textarea name="sub_services[0][text_on_hover]" id="hover-editor-0" class="form-control"
                                        rows="4" placeholder="Enter hover text"></textarea>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Create Service</button>
                <a href="{{ route('service.index') }}" class="btn btn-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('js')
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
    const editorInstances = {};

    function initializeEditor(selector, editorId) {
        const el = document.querySelector(selector);
        if (!el) return;
        ClassicEditor.create(el, {
            toolbar: [
            'heading', '|',
            'bold', 'italic', 'underline', '|',
            'bulletedList', 'numberedList', '|',
            'link', 'blockQuote', 'insertTable', '|',
            'undo', 'redo'
        ]
        }).then(editor => {
            editorInstances[editorId] = editor;
        }).catch(error => console.error(error));
    }

    document.addEventListener("DOMContentLoaded", function() {
        initializeEditor('#main_content', 'main_content');
        initializeEditor('#home_page_image_hover_text', 'home_page_image_hover_text');
        document.querySelectorAll('[id^="hover-editor-"]').forEach(el => {
            initializeEditor(`#${el.id}`, el.id);
        });
    });

    function reindexSubServices() {
        const groups = document.querySelectorAll('#sub-services-wrapper .sub-service-group');
        groups.forEach((group, index) => {
            group.setAttribute('data-index', index);
            group.querySelectorAll('input, textarea').forEach(input => {
                const name = input.getAttribute('name');
                if (name) {
                    input.setAttribute('name', name.replace(/sub_services\[\d+\]/, `sub_services[${index}]`));
                }
            });

            const textarea = group.querySelector('textarea');
            if (textarea) {
                const oldId = textarea.id;
                const newId = `hover-editor-${index}`;
                textarea.setAttribute('id', newId);
                if (editorInstances[oldId]) {
                    editorInstances[oldId].destroy().then(() => {
                        delete editorInstances[oldId];
                        initializeEditor(`#${newId}`, newId);
                    });
                }
            }
        });
    }

    function addSubService() {
        const wrapper = document.getElementById('sub-services-wrapper');
        const index = wrapper.querySelectorAll('.sub-service-group').length;
        const id = `hover-editor-${index}`;

        const html = `
        <div class="sub-service-group card border shadow-sm p-4 mb-4 position-relative" data-index="${index}">
            <button type="button" class="btn-close position-absolute top-0 end-0 m-3"
                onclick="removeSubService(this)" aria-label="Close"></button>
            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label">Sub Service Name</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-card-heading"></i></span>
                        <input type="text" name="sub_services[${index}][name]" class="form-control" placeholder="Enter sub-service name">
                    </div>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Image</label>
                    <div class="border rounded-3 p-3 shadow-sm d-flex align-items-center gap-3 bg-light mb-2">
                        <i class="bi bi-image fs-4 text-secondary"></i>
                        <input type="file" name="sub_services[${index}][image]" class="form-control border-0 bg-transparent shadow-none p-0">
                    </div>
                    <div class="form-text">Recommended size: 643px × 360px</div>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Hover Text</label>
                    <textarea name="sub_services[${index}][text_on_hover]" id="${id}" class="form-control" rows="4"
                        placeholder="Enter hover text"></textarea>
                </div>
            </div>
        </div>`;

        wrapper.insertAdjacentHTML('beforeend', html);
        initializeEditor(`#${id}`, id);
    }

    function removeSubService(btn) {
        const group = btn.closest('.sub-service-group');
        const textarea = group.querySelector('textarea');
        const editorId = textarea.id;
        if (editorInstances[editorId]) {
            editorInstances[editorId].destroy().then(() => {
                delete editorInstances[editorId];
                group.remove();
                reindexSubServices();
            });
        } else {
            group.remove();
            reindexSubServices();
        }
    }
</script>
@endpush
