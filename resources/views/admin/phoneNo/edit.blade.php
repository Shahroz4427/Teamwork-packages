@extends('layouts.admin')

@section('content')


@section('title')
    Phone & Email | Team Work Packages
@endsection

<div class="mb-4">
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="#"><i class="bi bi-globe2 small me-2"></i> Dashboard</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ url()->previous() }}">Phone & Email</a>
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

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-body">
        <form method="post" action="{{ route('phone.update') }}">
            @csrf
            <input type="hidden" name="phone_id" value="{{ $phoneNo?->id ?? '' }}" />
            <input type="hidden" name="email_id" value="{{ $websiteEmail?->id ?? '' }}" />
            <div class="mb-3">
                <label for="phone_number" class="form-label">Phone Number</label>
                <input type="text" class="form-control" name="phone_number" value="{{ $phoneNo?->phone_number ?? old('phone_number') }}" id="phone_number">
            </div>

            <div class="mb-3">
                <label for="website-email" class="form-label">Email</label>
                <input type="text" class="form-control" name="email" value="{{ $websiteEmail?->email ?? old('website-email') }}" id="email">
            </div>


            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ url()->previous() }}" class="btn btn-secondary ms-2">Cancel</a>
        </form>
    </div>
</div>

@endsection
