@extends('layouts.admin')

@section('content')


@section('title')
Contact Us | Team Work Packages
@endsection

@section('css')
<link rel="stylesheet" href="{{ asset('admin_panel/libs/lightbox/magnific-popup.css') }}" type="text/css">

<style>
    .delete-btn {
        width: 100%;
        background: transparent;
        border: transparent;
        text-align: left;
        padding: 0px;
    }

    .detail-cell {
        background-color: #f9f9f9;
        padding: 10px !important;
        overflow-x: auto;
    }

    .message-wrapper {
        max-width: 100%;
        overflow-wrap: break-word;
        word-break: break-word;
        white-space: pre-wrap;
    }

    .description-cell {
        max-width: 100%;
        overflow-wrap: break-word;
        word-break: break-word;
        white-space: pre-wrap;
    }
</style>



@endsection


<div class="mb-4">
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="#">
                    <i class="bi bi-globe2 small me-2"></i> Dashboard
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
        </ol>
    </nav>
</div>
<div class="card">
    <div class="card-body">
        <div class="d-md-flex gap-4 align-items-center">
            <div class="d-none d-md-flex">Contact Submissions</div>
            <div class="d-md-flex gap-4 align-items-center">
                <form class="mb-3 mb-md-0">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <select class="form-select" id="sortOrder">
                                <option value="desc" @if($sortOrder == 'desc') selected @endif>Desc</option>
                                <option value="asc" @if($sortOrder == 'asc') selected @endif>Asc</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" id="recordsPerPage">
                                <option value="10">10</option>
                                <option value="20">20</option>
                                <option value="30">30</option>
                                <option value="40">40</option>
                                <option value="50">50</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group">
                                <input type="text" class="form-control" id="searchInput" placeholder="Search">
                                <button class="btn btn-outline-light" type="button">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-custom table-lg mb-0 w-100" id="orders">
        <thead>
            <tr>
                <th></th>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($contactUs as $contact)
            <tr class="main-table-row">
                <td>
                    <span class="tr-btn" style="cursor: pointer;">
                        <i class="bi bi-chevron-down"></i>
                    </span>
                </td>
                <td>
                    <a href="#">#{{ $contact->id }}</a>
                </td>
                <td>{{ $contact->name }}</td>
                <td>{{ $contact->email }}</td>
                <td>{{ $contact->mobile }}</td>
                <td class="text-end">
                    <div class="d-flex">
                        <div class="dropdown ms-auto">
                            <a href="#" data-bs-toggle="dropdown" class="btn btn-floating" aria-haspopup="true"
                                aria-expanded="false">
                                <i class="bi bi-three-dots"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <form method="post" action="{{ route('contact.delete') }}" id="deleteForm">
                                    @csrf
                                    <input type="hidden" name="delete_id" value="{{ $contact->id }}" />
                                    <button class="delete-btn" type="submit" onclick="confirmDelete()">
                                        <a class="dropdown-item">Delete</a>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
            <tr class="d-none tr-detail">
                <td colspan="12" class="detail-cell">
                    <div class="message-wrapper">
                        <div class="description-cell"><strong>Message: </strong>{{ $contact->description }}</div>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $contactUs->links('vendor.pagination.bootstrap-5') }}



@endsection()

@push('js')
<script src="{{ asset('admin_panel/libs/lightbox/jquery.magnific-popup.min.js') }}"></script>
<script>
    $('.image-popup').magnificPopup({
    type: 'image',
    zoom: {
        enabled: true,
        duration: 300,
        easing: 'ease-in-out',
        opener: function(openerElement) {
            return openerElement.is('img') ? openerElement : openerElement.find('img');
        }
    }
});
</script>
<script>
    $(document).ready(function () {
    $('#recordsPerPage').on('change', function () {
        updateUrl();
    });

    $('#sortOrder').on('change', function () {
        var recordsPerPage = $('#recordsPerPage').val();
        var sortOption = $(this).val();
        window.location.href = "{{ route('service.contact-us') }}?page=1&records=" + recordsPerPage + "&sort=" + sortOption;
    });

    function updateUrl() {
        var recordsPerPage = $('#recordsPerPage').val();
        var sortOption = $('#sortOrder').val();
        var currentPage = {{ $contactUs->currentPage() }};
        var newUrl = "{{ route('service.contact-us') }}?page=" + currentPage + "&records=" + recordsPerPage + "&sort=" + sortOption;
        window.location.href = newUrl;
    }
});
</script>
<script>
    $(document).ready(function () {
    $('#searchInput').on('input', function () {
        var searchText = $(this).val().toLowerCase();
        $('#orders tbody tr.main-table-row').each(function () {
            var nameColumn = $(this).find('td:nth-child(3)').text().toLowerCase(); 
            var isVisible = nameColumn.includes(searchText);
            $(this).toggle(isVisible);
            $(this).next('.tr-detail').toggle(isVisible);
        });
    });

    window.onsubmit = function (event) {
        var form = event.target;

        if (form.id === 'deleteForm') {
            var confirmation = confirm("Are you sure you want to delete?");

            if (!confirmation) {
                event.preventDefault();
            }
        }

        if (form.id === 'publishForm') {
            var confirmation = confirm("Are you sure you want to publish blog now?");

            if (!confirmation) {
                event.preventDefault();
            }
        }
    };

    $('.tr-btn').on('click', function () {
        $(this).closest('tr.main-table-row').next('.tr-detail').toggleClass('d-none');
    });
});

</script>
@endpush