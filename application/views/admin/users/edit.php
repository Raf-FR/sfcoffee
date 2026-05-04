<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-5">
        <h5 class="fw-bold text-warning mb-4"><i class="fas fa-user-edit me-2"></i> Edit Data Admin</h5>
        
        <form action="<?= site_url('admin/users_update') ?>" method="POST">
            <input type="hidden" name="id" value="<?= $user->id ?>">

            <div class="mb-4">
                <label class="form-label fw-bold text-secondary">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control form-control-lg rounded-3" value="<?= $user->nama_lengkap ?>" required>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label fw-bold text-secondary">Username</label>
                    <input type="text" name="username" class="form-control form-control-lg rounded-3" value="<?= $user->username ?>" required>
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label fw-bold text-secondary">Password Baru</label>
                    <input type="password" name="password" class="form-control form-control-lg rounded-3" placeholder="Kosongkan jika tidak diganti">
                    <small class="text-muted d-block mt-1">* Isi hanya jika ingin mengganti password lama.</small>
                </div>
            </div>

            <hr class="my-4 opacity-25">

            <div class="d-flex gap-3">
                <button type="submit" class="btn btn-warning text-white btn-lg rounded-pill px-5 fw-bold shadow">
                    <i class="fas fa-save me-2"></i> Update User
                </button>
                <a href="<?= site_url('admin/users') ?>" class="btn btn-outline-secondary btn-lg rounded-pill px-4 fw-bold">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>