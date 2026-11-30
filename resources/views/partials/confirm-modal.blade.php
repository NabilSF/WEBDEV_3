<div class="modal fade" id="invDeleteModal" tabindex="-1" aria-labelledby="invDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-danger d-flex align-items-center gap-2" id="invDeleteModalLabel">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span>Konfirmasi Hapus <span id="invDeleteItemType">Data</span></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body py-3">
                <p class="mb-2">
                    Apakah Anda yakin ingin menghapus <strong id="invDeleteItemName" class="text-dark">data ini</strong>?
                </p>
                <p class="text-muted small mb-0">
                    Tindakan ini tidak dapat dibatalkan. Data kategori atau lokasi yang masih digunakan oleh inventaris akan dilindungi oleh sistem.
                </p>
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <form id="invDeleteForm" method="POST" action="#" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
