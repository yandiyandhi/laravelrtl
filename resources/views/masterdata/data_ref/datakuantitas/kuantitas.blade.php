@extends('layouts.app')
@section('title', 'Kuantitas')
@section('content')
    <div class="layout-page">
        <!-- Navbar -->
        @include('layouts.navbar')
        <!-- / Navbar -->

        <div class="container-xxl flex-grow-1 container-p-y">

            @include('partials.alert')

            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Kuantitas</h5>
                    <a href="javascript:void(0)" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                        data-bs-target="#modalTambahKuantitas">
                        <i class="ti ti-plus me-1"></i> Tambah Kuantitas
                    </a>
                </div>
                <div class="table-responsive text-nowrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Name</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @forelse ($qty as $qtys)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $qtys->nama_kuantitas }}</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <!-- Edit -->
                                            <a href="javascript:void(0)"
                                                class="btn btn-sm btn-icon btn-outline-primary cursor-pointer"
                                                title="Edit" data-bs-toggle="modal" data-bs-target="#modalUbahKuantitas"
                                                data-id="{{ $qtys->id }}" data-name="{{ $qtys->nama_kuantitas }}">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>

                                            <!-- Delete -->
                                            <button type="button"
                                                class="btn btn-sm btn-icon btn-outline-danger deleteKuantitas"
                                                data-id="{{ $qtys->id }}" data-name="{{ $qtys->nama_kuantitas }}"
                                                title="Hapus" id="confirm-text">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Data tidak ada</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <form id="formDeleteKuantitas" method="POST">
        @csrf
        @method('DELETE')
    </form>

    @include('masterdata.data_ref.datakuantitas.tambahKuantitas')
    @include('masterdata.data_ref.datakuantitas.ubahKuantitas')
@endsection

@push('myscript')
    <script src="{{ asset('js/script/script.js') }}"></script>
@endpush
