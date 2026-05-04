<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Promosi</h1>
    <div class="card shadow mb-4">
        <div class="card-body">
            <?= form_open_multipart('admin/promosi_update'); ?>
                <input type="hidden" name="id" value="<?= $p->id ?>">
                <input type="hidden" name="gambar_lama" value="<?= $p->gambar ?>">

                <div class="form-group mb-3">
                    <label>Judul Promosi</label>
                    <input type="text" name="judul" class="form-control" value="<?= $p->judul ?>" required>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>Diskon (%)</label>
                        <input type="number" name="diskon_persen" class="form-control" value="<?= $p->diskon_persen ?>">
                    </div>
                    <div class="col-md-6">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="aktif" <?= ($p->status=='aktif')?'selected':'' ?>>Aktif</option>
                            <option value="nonaktif" <?= ($p->status=='nonaktif')?'selected':'' ?>>Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" class="form-control" value="<?= $p->tanggal_mulai ?>">
                    </div>
                    <div class="col-md-6">
                        <label>Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" class="form-control" value="<?= $p->tanggal_selesai ?>">
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"><?= $p->deskripsi ?></textarea>
                </div>

                <div class="form-group mb-3">
                    <label>Ganti Gambar (Opsional)</label><br>
                    <img src="<?= base_url('assets/img/'.$p->gambar) ?>" width="100" class="mb-2 border rounded">
                    <input type="file" name="gambar" class="form-control">
                </div>

                <button type="submit" class="btn btn-success">Update</button>
                <a href="<?= site_url('admin/promosi') ?>" class="btn btn-secondary">Batal</a>

            <?= form_close(); ?>
        </div>
    </div>
</div>