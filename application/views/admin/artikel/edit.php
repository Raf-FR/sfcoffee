<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-5">
        <h5 class="fw-bold text-warning mb-4"><i class="fas fa-edit me-2"></i> Edit Artikel</h5>
        
        <?= form_open_multipart('admin/artikel_update') ?>
            <input type="hidden" name="id" value="<?= $artikel->id ?>">

            <div class="row">
                <div class="col-md-8">
                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary">Judul Artikel</label>
                        <input type="text" name="judul" class="form-control form-control-lg rounded-3" value="<?= $artikel->judul ?>" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary">Konten Artikel</label>
                        <textarea name="konten" class="form-control rounded-3" style="height: 300px;" required><?= $artikel->konten ?></textarea>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card bg-light border-0 p-3 rounded-4 mb-3">
                        <label class="form-label fw-bold text-secondary">Pengaturan</label>
                        
                        <div class="mb-3">
                            <label class="small text-muted">Kategori</label>
                            <select name="id_kategori" class="form-select rounded-3">
                                <?php foreach($kategori as $k): ?>
                                    <option value="<?= $k->id ?>" <?= ($k->id == $artikel->id_kategori) ? 'selected' : '' ?>>
                                        <?= $k->nama_kategori ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="small text-muted">Penulis</label>
                            <select name="id_penulis" class="form-select rounded-3">
                                <?php foreach($penulis as $p): ?>
                                    <option value="<?= $p->id ?>" <?= ($p->id == $artikel->id_penulis) ? 'selected' : '' ?>>
                                        <?= $p->nama_penulis ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="small text-muted">Status</label>
                            <select name="status" class="form-select rounded-3">
                                <option value="published" <?= ($artikel->status == 'published') ? 'selected' : '' ?>>Tayang</option>
                                <option value="draft" <?= ($artikel->status == 'draft') ? 'selected' : '' ?>>Draft</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="small text-muted">Gambar Cover (Opsional)</label>
                            <?php if($artikel->gambar): ?>
                                <img src="<?= base_url('assets/img/'.$artikel->gambar) ?>" class="img-fluid rounded mb-2 d-block w-100 object-fit-cover" style="height: 120px;">
                            <?php endif; ?>
                            <input type="file" name="gambar" class="form-control rounded-3" accept="image/*">
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning text-white btn-lg rounded-pill fw-bold shadow-sm">
                            <i class="fas fa-save me-2"></i> Update Artikel
                        </button>
                        <a href="<?= site_url('admin/artikel') ?>" class="btn btn-outline-secondary rounded-pill fw-bold">Batal</a>
                    </div>
                </div>
            </div>
        <?= form_close() ?>
    </div>
</div>