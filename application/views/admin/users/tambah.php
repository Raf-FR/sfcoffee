<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-5">
        <h5 class="fw-bold text-primary mb-4"><i class="fas fa-user-plus me-2"></i> Tambah Admin Baru</h5>
        
        <form action="<?= site_url('admin/users_simpan') ?>" method="POST">
            <div class="mb-4">
                <label class="form-label fw-bold text-secondary">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control form-control-lg rounded-3" required placeholder="Contoh: Budi Santoso">
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label fw-bold text-secondary">Username (Untuk Login)</label>
                    <input type="text" name="username" class="form-control form-control-lg rounded-3" required placeholder="Contoh: admin2">
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label fw-bold text-secondary">Password</label>
                    <input type="password" name="password" class="form-control form-control-lg rounded-3" required placeholder="Minimal 6 karakter">
                </div>
            </div>

            <hr class="my-4 opacity-25">

            <div class="d-flex gap-3">
                <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow">
                    <i class="fas fa-save me-2"></i> Simpan User
                </button>
                <a href="<?= site_url('admin/users') ?>" class="btn btn-outline-secondary btn-lg rounded-pill px-4 fw-bold">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>