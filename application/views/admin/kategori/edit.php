<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-5">
        <h5 class="fw-bold text-warning mb-4"><i class="fas fa-edit me-2"></i> Edit Kategori</h5>
        
        <form action="<?= site_url('admin/kategori_update') ?>" method="POST">
            <input type="hidden" name="id" value="<?= $kategori->id ?>">

            <div class="mb-4">
                <label class="form-label fw-bold text-secondary">Nama Kategori <span class="text-danger">*</span></label>
                <input type="text" name="nama_kategori" class="form-control form-control-lg rounded-3" value="<?= $kategori->nama_kategori ?>" required>
            </div>
            
            <div class="d-flex gap-3">
                <button type="submit" class="btn btn-warning text-white btn-lg rounded-pill px-5 fw-bold shadow">
                    <i class="fas fa-save me-2"></i> Update
                </button>
                <a href="<?= site_url('admin/kategori') ?>" class="btn btn-outline-secondary btn-lg rounded-pill px-4 fw-bold">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>