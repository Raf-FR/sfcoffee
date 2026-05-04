<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Data Menu</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <?= form_open_multipart('admin/menu_update'); ?>
                
                <input type="hidden" name="id" value="<?= $menu->id ?>">

                <div class="form-group mb-3">
                    <label class="fw-bold">Nama Menu <span class="text-danger">*</span></label>
                    <input type="text" name="nama_menu" class="form-control" value="<?= $menu->nama_menu ?>" required>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="fw-bold">Kategori <span class="text-danger">*</span></label>
                        <select name="id_kategori" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach($kategori as $k): ?>
                                <option value="<?= $k->id ?>" <?= ($menu->id_kategori == $k->id) ? 'selected' : '' ?>>
                                    <?= $k->nama_kategori ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold">Harga (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="harga" class="form-control" value="<?= $menu->harga ?>" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="fw-bold">Status Ketersediaan <span class="text-danger">*</span></label>
                        <select name="status" class="form-control">
                            <option value="tersedia" <?= ($menu->status == 'tersedia') ? 'selected' : '' ?>>Tersedia</option>
                            <option value="habis" <?= ($menu->status == 'habis') ? 'selected' : '' ?>>Habis</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold">Label Rekomendasi (Opsional)</label>
                        <input type="text" name="rekomendasi" class="form-control" value="<?= $menu->rekomendasi ?>">
                    </div>
                </div>

                <div class="mb-4 p-3 border rounded bg-warning bg-opacity-10">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_best_seller" value="1" id="bestSellerCheck" <?= ($menu->is_best_seller == 1) ? 'checked' : '' ?> style="transform: scale(1.3); margin-right: 10px;">
                        <label class="form-check-label fw-bold text-dark" for="bestSellerCheck">
                            <i class="fas fa-crown text-warning me-1"></i> Jadikan Menu Favorit / Best Seller?
                        </label>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label class="fw-bold">Deskripsi Menu</label>
                    <textarea name="deskripsi" class="form-control" rows="3"><?= $menu->deskripsi ?></textarea>
                </div>

                <div class="form-group mb-4">
                    <label class="fw-bold">Gambar Menu</label><br>
                    <div class="mb-2">
                        <img src="<?= base_url('assets/img/'.$menu->gambar) ?>" width="150" class="img-thumbnail rounded shadow-sm">
                    </div>
                    <input type="file" name="gambar" class="form-control">
                </div>

                <hr>
                <button type="submit" class="btn btn-warning px-4 fw-bold">Update Menu</button>
                <a href="<?= site_url('admin/menu') ?>" class="btn btn-secondary px-4">Batal</a>

            <?= form_close(); ?>
        </div>
    </div>
</div>