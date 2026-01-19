<div class="modal fade" id="modalTambahRak" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Tambah Rak</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" action="{{ route('rak.store') }}">
                @csrf
                <div class="modal-body">

                    <div class="mb-2">
                        <label class="form-label">Nama Rak</label>
                        <input type="text" name="nama_rak" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Lokasi</label>
                        <input type="text" name="lokasi" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Level</label>
                        <select name="level_id" id="level_id" class="form-select select2" required>
                            <option value="">-- Pilih Level --</option>
                            @foreach ($lvl as $lvls)
                                <option value="{{ $lvls->id }}">
                                    {{ $lvls->nama_level }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>

        </div>
    </div>
</div>
