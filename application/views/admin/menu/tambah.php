<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-5">
        <h5 class="fw-bold text-success mb-4"><i class="fas fa-utensils me-2"></i> Tambah Menu Baru</h5>
        
        <?= form_open_multipart('admin/menu_simpan') ?>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label fw-bold text-secondary">Nama Menu <span class="text-danger">*</span></label>
                    <input type="text" name="nama_menu" class="form-control form-control-lg rounded-3" required placeholder="Contoh: Kopi Susu Gula Aren">
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label fw-bold text-secondary">Harga (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="harga" class="form-control form-control-lg rounded-3" required placeholder="Contoh: 18000">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label fw-bold text-secondary">Kategori <span class="text-danger">*</span></label>
                    <select name="id_kategori" class="form-select form-select-lg rounded-3" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach($kategori as $k): ?>
                            <option value="<?= $k->id ?>"><?= $k->nama_kategori ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label fw-bold text-secondary">Status Ketersediaan</label>
                    <select name="status" class="form-select form-select-lg rounded-3">
                        <option value="tersedia">Tersedia</option>
                        <option value="habis">Habis</option>
                    </select>
                </div>
            </div>

            <div class="mb-4 p-3 border rounded bg-warning bg-opacity-10">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_best_seller" value="1" id="bestSellerCheck" style="transform: scale(1.3); margin-right: 10px;">
                    <label class="form-check-label fw-bold text-dark" for="bestSellerCheck">
                        <i class="fas fa-crown text-warning me-1"></i> Jadikan Menu Favorit / Best Seller?
                    </label>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold text-secondary">Deskripsi Menu</label>
                <textarea name="deskripsi" class="form-control rounded-3" rows="3"></textarea>
            </div>
            
            <div class="row align-items-center mb-5">
                <div class="col-md-6 mb-3 mb-md-0">
                    <label class="form-label fw-bold text-secondary">Label Rekomendasi (Opsional)</label>
                    <input type="text" name="rekomendasi" class="form-control rounded-3" placeholder="Contoh: Chef Choice">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold text-secondary">Upload Foto Menu</label>
                    <input type="file" name="gambar" class="form-control rounded-3" accept="image/*">
                </div>
            </div>

            <div class="d-flex gap-3">
                <button type="submit" class="btn btn-success btn-lg rounded-pill px-5 fw-bold shadow">Simpan Menu</button>
                <a href="<?= site_url('admin/menu') ?>" class="btn btn-outline-secondary btn-lg rounded-pill px-4 fw-bold">Batal</a>
            </div>
        <?= form_close() ?>
    </div>
</div>