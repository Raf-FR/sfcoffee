<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Tambah Promosi</h1>
    <div class="card shadow mb-4">
        <div class="card-body">
            <?= form_open_multipart('admin/promosi_simpan'); ?>
                
                <div class="form-group mb-3">
                    <label>Judul Promosi</label>
                    <input type="text" name="judul" class="form-control" required>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>Diskon (%)</label>
                        <input type="number" name="diskon_persen" class="form-control" value="0">
                    </div>
                    <div class="col-md-6">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label>Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" class="form-control" required>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                </div>

                <div class="form-group mb-3">
                    <label>Upload Banner</label>
                    <input type="file" name="gambar" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= site_url('admin/promosi') ?>" class="btn btn-secondary">Batal</a>

            <?= form_close(); ?>
        </div>
    </div>
</div>