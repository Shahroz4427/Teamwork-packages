@extends('layouts.admin')

@section('content')


    @section('title')
        Manage Pie Chart | Team Work Packages
    @endsection

    <div class="mb-4">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="#">
                        <i class="bi bi-globe2 small me-2"></i>Dashboard
                    </a>
                </li>
                <li class="breadcrumb-item" aria-current="page">
                    <a class="breadcrumb-item active" href="/pie-chart/edit"> Manage Pie Chart </a>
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

    <form method="POST" action="{{ route('pie-chart.update') }}">
        @method('PUT')
        @csrf
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white mt-2">
                <h3 class="mb-0"><i class="bi bi-pie-chart-fill me-1"></i> Percentage Units</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach (['quality' => 'Quality (%)', 'sustainable' => 'Sustainable (%)', 'design' => 'Design (%)'] as $key => $label)
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">{{ $label }}</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-percent"></i></span>
                                <input type="number" class="form-control" name="{{ $key }}_percentage_unit"
                                       value="{{ old("{$key}_percentage_unit", $units?->{"{$key}_percentage_unit"}) }}">
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </div>
        </div>
    </form>
@endsection
