@extends('layouts.admin')
@section('content')

@section('title')
Phone Number | Team Work Packages
@endsection

    <div class="mb-4">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="#">
                        <i class="bi bi-globe2 small me-2"></i>Manage Phone Number
                    </a>
                </li>
                <li class="breadcrumb-item" aria-current="page">
                    <a class="breadcrumb-item active" href="/phone-number/create"> Phone Number </a>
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
            <form method="post" action="{{ route('phone.create') }}">
                @csrf
                <div class="mb-3">
                    <label for="phone_number" class="form-label">Phone Number</label>
                    <input type="text" class="form-control" name="phone_number" id="phone_number">
                </div>

                <button type="submit" class="btn btn-primary">Add Phone Number</button>
                <a href="{{ url()->previous() }}" type="submit" class="btn btn-default">Cancel</a>
            </form>
        </div>
    </div>


@endsection
