<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-5">
        <h5 class="fw-bold text-primary mb-4"><i class="fas fa-pen-nib me-2"></i> Tulis Artikel Baru</h5>
        
        <?= form_open_multipart('admin/artikel_simpan') ?>
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary">Judul Artikel</label>
                        <input type="text" name="judul" class="form-control form-control-lg rounded-3" required placeholder="Contoh: Manfaat Kopi Hitam">
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary">Konten Artikel</label>
                        <textarea name="konten" class="form-control rounded-3" style="height: 300px;" required placeholder="Tulis isi artikel di sini..."></textarea>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card bg-light border-0 p-3 rounded-4 mb-3">
                        <label class="form-label fw-bold text-secondary">Pengaturan</label>
                        
                        <div class="mb-3">
                            <label class="small text-muted">Kategori</label>
                            <select name="id_kategori" class="form-select rounded-3">
                                <?php foreach($kategori as $k): ?>
                                    <option value="<?= $k->id ?>"><?= $k->nama_kategori ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="small text-muted">Penulis</label>
                            <select name="id_penulis" class="form-select rounded-3">
                                <?php foreach($penulis as $p): ?>
                                    <option value="<?= $p->id ?>"><?= $p->nama_penulis ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="small text-muted">Status</label>
                            <select name="status" class="form-select rounded-3">
                                <option value="published">Tayang (Published)</option>
                                <option value="draft">Simpan (Draft)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="small text-muted">Gambar Cover</label>
                            <input type="file" name="gambar" class="form-control rounded-3" accept="image/*">
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold shadow-sm">
                            <i class="fas fa-paper-plane me-2"></i> Terbitkan
                        </button>
                        <a href="<?= site_url('admin/artikel') ?>" class="btn btn-outline-secondary rounded-pill fw-bold">Batal</a>
                    </div>
                </div>
            </div>
        <?= form_close() ?>
    </div>
</div>