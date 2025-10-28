@extends('layouts.admin')
@section('content')

@section('title')
Manage Location & Time | Team Work Packages
@endsection

<div class="mb-4">
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="#">
                    <i class="bi bi-globe2 small me-2"></i>Manage Location & Time
                </a>
            </li>
            <li class="breadcrumb-item" aria-current="page">
                <a class="breadcrumb-item active" href="/location"> Location </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Create</li>
        </ol>
    </nav>
</div>
@if ($errors->any())
<div style=" color: #e70619;
        background-color: #ffffff;
        border-color: #f10e25;" class="alert">
    @foreach ($errors->all() as $error)
    <li>
        {{ $error }}
    </li>
    @endforeach
</div>
@endif


<div class="card">
    <div class="card-body">
        <form method="post" action="{{ route('location.add') }}">
            @csrf
            <div class="mb-3">
                <label for="location" class="form-label">Location</label>
                <input type="text" class="form-control" name="location" value="" id="location" required maxlength="100">
            </div>

            <div class="mb-3">
                <label for="hours_of_operations" class="form-label">Hours Of Operations</label>
                <textarea class="form-control" name="hours_of_operations" id="hours_of_operations" rows="3" required maxlength="100"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Add</button>
            <a href="{{ url()->previous() }}" class="btn btn-secondary ms-2">Cancel</a>
        </form>
    </div>
</div>


@endsection
@push('js')
<script>
    $('.clockpicker-autoclose').clockpicker({
            autoclose: true
    });
</script>
@endpush
