<div class="modal fade" id="modalTambahKuantitas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Tambah Kuantitas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" action="{{ route('kuantitas.store') }}">
                @csrf
                <div class="modal-body">

                    <div class="mb-2">
                        <label class="form-label">Nama Kuantitas</label>
                        <input type="text" name="nama_kuantitas" class="form-control" placeholder="Dus,Kg,Cm,M"
                            required>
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
