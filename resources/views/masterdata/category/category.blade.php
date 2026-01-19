@extends('layouts.app')
@section('title', 'Category')
@section('content')
    <div class="layout-page">
        <!-- Navbar -->
        @include('layouts.navbar')
        <!-- / Navbar -->

        <div class="container-xxl flex-grow-1 container-p-y">

            @include('partials.alert')

            <div class="row g-6">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h5 class="mb-0">Kategori</h5>
                            <a href="javascript:void(0)" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                data-bs-target="#modalTambahCategory">
                                <i class="ti ti-plus me-1"></i> Tambah Kategori
                            </a>
                        </div>
                        <div class="table-responsive text-nowrap">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Name</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="table-border-bottom-0">
                                    @forelse ($categories as $category)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $category->name }}</td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <!-- Edit -->
                                                    <a href="javascript:void(0)"
                                                        class="btn btn-sm btn-icon btn-outline-primary cursor-pointer"
                                                        title="Edit" data-bs-toggle="modal"
                                                        data-bs-target="#modalEditCategory" data-id="{{ $category->uuid }}"
                                                        data-name="{{ $category->name }}">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </a>

                                                    <!-- Delete -->
                                                    <button type="button"
                                                        class="btn btn-sm btn-icon btn-outline-danger deleteCategory"
                                                        data-id="{{ $category->uuid }}" data-name="{{ $category->name }}"
                                                        title="Hapus" id="confirm-text">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center">Data tidak ada</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row g-6">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <div class="">
                                <h5 class="mb-0">Rak</h5>
                            </div>
                            <div>
                                <a href="javascript:void(0)" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#modalTambahRak">
                                    <i class="ti ti-plus me-1"></i> Tambah Rak
                                </a>
                            </div>
                        </div>
                        <div class="table-responsive text-nowrap">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Kode Rak</th>
                                        <th>Gudang</th>
                                        <th>Level</th>
                                        <th>Ketarangan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="table-border-bottom-0">
                                    @forelse ($rak as $raks)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $raks->nama_rak }}</td>
                                            <td>{{ $raks->kode_rak }}</td>
                                            <td>{{ $raks->lokasi }}</td>
                                            <td>{{ $raks->level->nama_level }}</td>
                                            <td>{{ $raks->keterangan }}</td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <!-- Edit -->
                                                    <a href="javascript:void(0)"
                                                        class="btn btn-sm btn-icon btn-outline-primary cursor-pointer select2"
                                                        title="Edit" data-bs-toggle="modal" data-bs-target="#modalUbahRak"
                                                        data-id="{{ $raks->id }}" data-kode="{{ $raks->kode_rak }}"
                                                        data-name="{{ $raks->nama_rak }}"
                                                        data-lokasi="{{ $raks->lokasi }}"
                                                        data-level="{{ $raks->level_id }}"
                                                        data-ket="{{ $raks->keterangan }}">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </a>

                                                    <!-- Delete -->
                                                    <button type="button"
                                                        class="btn btn-sm btn-icon btn-outline-danger deleteRak"
                                                        data-id="{{ $raks->id }}" data-name="{{ $raks->nama_rak }}"
                                                        title="Hapus" id="confirm-text">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">Data tidak ada</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form id="formDeleteCategory" method="POST">
        @csrf
        @method('DELETE')
    </form>

    <form id="formDeleteRak" method="POST">
        @csrf
        @method('DELETE')
    </form>


    @include('masterdata.category.createcategory')
    @include('masterdata.category.editcategory')

    @include('masterdata.rak.createrak')
    @include('masterdata.rak.ubahrak')
@endsection

@push('myscript')
    <script src="{{ asset('js/script/script.js') }}"></script>
@endpush
