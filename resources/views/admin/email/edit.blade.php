@extends('layouts.admin')

@section('content')


@section('title')
Email | Team Work Packages
@endsection

<div class="mb-4">
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="#">
                    <i class="bi bi-globe2 small me-2"></i>Manage Email
                </a>
            </li>
            <li class="breadcrumb-item" aria-current="page">
                <a class="breadcrumb-item active" href="{{ route('email.edit') }}"> Email </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Update</li>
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
        <form method="post" action="{{ route('email.update') }}">
            @csrf
            <input type="hidden" name="email" value="{{ $websiteEmail?->id ?? '' }}" />

            <div class="mb-3">
                <label for="website-email" class="form-label">Email</label>
                <input type="text" class="form-control" name="website-email" value="{{ $websiteEmail?->email ?? old('website-email') }}" id="email">
            </div>

            <button type="submit" class="btn btn-primary">Update Email</button>
            <a href="{{ url()->previous() }}" class="btn btn-secondary ms-2">Cancel</a>
        </form>
    </div>
</div>

@endsection
