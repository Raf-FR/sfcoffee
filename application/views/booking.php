<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-success">Reservasi & Pesan Menu</h2>
        <p class="text-muted">Isi data diri dan pilih menu favoritmu agar siap saji saat datang.</p>
    </div>

    <?php if(validation_errors()): ?>
        <div class="alert alert-danger"><?= validation_errors() ?></div>
    <?php endif; ?>
    <?= $this->session->flashdata('pesan'); ?>

    <form action="<?= site_url('booking/submit') ?>" method="POST" id="bookingForm">
        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 100px; z-index: 10;">
                    <div class="card-header bg-success text-white fw-bold rounded-top-4 p-3">
                        <i class="fas fa-user-edit me-2"></i> Data Reservasi
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" required placeholder="Budi Santoso">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Email</label>
                            <input type="email" name="email" class="form-control" required placeholder="email@contoh.com">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nomor WhatsApp</label>
                            <input type="number" name="telepon" class="form-control" required placeholder="0812xxxxx">
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label small fw-bold">Tanggal</label>
                                <input type="date" name="tanggal" class="form-control" required min="<?= date('Y-m-d') ?>">
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label small fw-bold">Jam</label>
                                <input type="time" name="jam" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Jumlah Orang</label>
                            <input type="number" name="jumlah" class="form-control" required min="1" placeholder="4">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Catatan (Opsional)</label>
                            <textarea name="catatan" class="form-control" rows="2" placeholder="Cth: Area non-smoking"></textarea>
                        </div>
                        
                        <div class="alert alert-warning border-warning border-opacity-25 mt-3">
                            <small class="d-block mb-1">Estimasi Total Pesanan:</small>
                            <h4 class="fw-bold mb-0 text-dark" id="totalDisplay">Rp 0</h4>
                            <small class="text-muted" style="font-size: 0.7rem;">*Bayar di kasir saat kedatangan</small>
                        </div>

                        <button type="submit" class="btn btn-success w-100 fw-bold rounded-pill py-2 shadow mt-2">
                            Booking Sekarang <i class="fas fa-paper-plane ms-1"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <h5 class="fw-bold mb-3 text-secondary"><i class="fas fa-utensils me-2"></i> Pilih Menu (Pre-Order)</h5>
                <p class="small text-muted mb-4">Anda bisa memesan makanan sekarang agar disiapkan sebelum Anda datang.</p>
                
                <div class="d-flex overflow-auto gap-2 mb-4 pb-2" style="white-space: nowrap;">
                    <button type="button" class="btn btn-outline-success rounded-pill active cat-filter" data-cat="all">Semua</button>
                    <?php foreach($kategori as $kat): ?>
                        <button type="button" class="btn btn-outline-success rounded-pill cat-filter" data-cat="cat-<?= $kat->id ?>">
                            <?= $kat->nama_kategori ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <div class="row g-3">
                    <?php foreach($menu_list as $m): ?>
                    <div class="col-md-6 menu-item cat-<?= $m->id_kategori ?>">
                        <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden d-flex flex-row align-items-center p-2">
                            <?php 
                                $img_path = './assets/img/' . $m->gambar;
                                $img_url = ($m->gambar && file_exists($img_path)) ? base_url('assets/img/'.$m->gambar) : 'https://placehold.co/100x100?text=Menu'; 
                            ?>
                            <img src="<?= $img_url ?>" class="rounded-3 object-fit-cover" style="width: 80px; height: 80px;" alt="<?= $m->nama_menu ?>">
                            
                            <div class="flex-grow-1 ms-3">
                                <h6 class="fw-bold mb-1 text-dark" style="font-size: 0.9rem;"><?= $m->nama_menu ?></h6>
                                <div class="text-success fw-bold small">Rp <?= number_format($m->harga, 0, ',', '.') ?></div>
                            </div>

                            <div class="d-flex align-items-center">
                                <button type="button" class="btn btn-sm btn-light border-0 rounded-circle text-secondary btn-min" data-id="<?= $m->id ?>" data-price="<?= $m->harga ?>">
                                    <i class="fas fa-minus"></i>
                                </button>
                                
                                <input type="number" name="menu_qty[<?= $m->id ?>]" id="qty-<?= $m->id ?>" class="form-control form-control-sm text-center mx-1 border-0 fw-bold bg-white" value="0" style="width: 40px;" readonly>
                                
                                <button type="button" class="btn btn-sm btn-success rounded-circle text-white btn-plus" data-id="<?= $m->id ?>" data-price="<?= $m->harga ?>">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let totalPrice = 0;

    // Fungsi Update Total
    function updateTotal(price, action) {
        if(action === 'add') {
            totalPrice += parseFloat(price);
        } else {
            totalPrice -= parseFloat(price);
        }
        document.getElementById('totalDisplay').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(totalPrice);
    }

    // Tombol Plus
    document.querySelectorAll('.btn-plus').forEach(btn => {
        btn.addEventListener('click', function() {
            let id = this.getAttribute('data-id');
            let price = this.getAttribute('data-price');
            let input = document.getElementById('qty-' + id);
            let currentVal = parseInt(input.value);
            
            input.value = currentVal + 1;
            updateTotal(price, 'add');
            
            this.closest('.card').classList.add('border-success', 'border');
        });
    });

    // Tombol Minus
    document.querySelectorAll('.btn-min').forEach(btn => {
        btn.addEventListener('click', function() {
            let id = this.getAttribute('data-id');
            let price = this.getAttribute('data-price');
            let input = document.getElementById('qty-' + id);
            let currentVal = parseInt(input.value);
            
            if (currentVal > 0) {
                input.value = currentVal - 1;
                updateTotal(price, 'remove');
            }
            
            if (input.value == 0) {
                this.closest('.card').classList.remove('border-success', 'border');
            }
        });
    });

    // Filter Kategori
    document.querySelectorAll('.cat-filter').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.cat-filter').forEach(b => b.classList.remove('active', 'bg-success', 'text-white'));
            this.classList.add('active', 'bg-success', 'text-white');

            let cat = this.getAttribute('data-cat');
            let items = document.querySelectorAll('.menu-item');

            items.forEach(item => {
                if (cat === 'all' || item.classList.contains(cat)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
});
</script>