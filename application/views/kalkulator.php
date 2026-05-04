<style>
    /* Hero Khusus Kalkulator */
    .calc-hero {
        background: linear-gradient(135deg, var(--primary-color) 0%, #1e3a12 100%);
        padding: 80px 0 120px;
        color: white;
        text-align: center;
        border-radius: 0 0 50% 50% / 20px;
        margin-bottom: -60px;
    }

    /* Card Input Utama */
    .calc-box {
        background: white; border-radius: 20px; padding: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15); max-width: 600px;
        margin: 0 auto 50px; position: relative; z-index: 10;
    }

    .input-group-lg .form-control {
        border-radius: 50px 0 0 50px; border: 2px solid #eee; border-right: none;
        padding-left: 25px; font-size: 1.2rem;
    }
    .input-group-lg .btn {
        border-radius: 0 50px 50px 0; padding-left: 25px; padding-right: 25px; font-weight: bold;
    }
    .form-control:focus { box-shadow: none; border-color: var(--secondary-color); }

    /* Hasil Paket Card */
    .package-card {
        border: none; border-radius: 15px; overflow: hidden;
        transition: transform 0.3s; background: white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08); height: 100%;
        opacity: 0; animation: slideUp 0.5s forwards;
    }
    .package-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
    
    .pkg-header { padding: 20px; text-align: center; border-bottom: 1px dashed rgba(0,0,0,0.1); }
    .pkg-title { font-weight: bold; margin: 0; }
    .pkg-body { padding: 20px; }
    
    /* Scrollbar List */
    .menu-scroll-area { max-height: 250px; overflow-y: auto; padding-right: 5px; }
    .menu-scroll-area::-webkit-scrollbar { width: 5px; }
    .menu-scroll-area::-webkit-scrollbar-thumb { background: #ddd; border-radius: 10px; }

    .menu-item-list li {
        display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 0.9rem;
        border-bottom: 1px solid #f0f0f0; padding-bottom: 5px;
    }
    
    .pkg-footer { background: white; border-top: 1px solid #eee; padding: 15px; }
    .loading-coffee { display: none; text-align: center; margin: 30px 0; }
    .fa-mug-hot { animation: bounce 1s infinite alternate; color: var(--secondary-color); }

    @keyframes bounce { from { transform: translateY(0); } to { transform: translateY(-10px); } }
    @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div class="calc-hero">
    <div class="container">
        <h1 class="fw-bold mb-3">Kalkulator Pas di Kantong 💸</h1>
        <p class="lead opacity-75">Bingung mau makan apa? Masukkan budgetmu, biar kami yang racikkan menunya!</p>
    </div>
</div>

<div class="container">
    <div class="calc-box">
        <label class="form-label fw-bold text-muted mb-3">Kamu punya budget berapa hari ini?</label>
        <div class="input-group input-group-lg">
            <span class="input-group-text bg-white border-end-0 text-muted">Rp</span>
            <input type="number" id="budgetInput" class="form-control" placeholder="Contoh: 25000" min="0">
            <button class="btn btn-warning text-white" type="button" id="btnHitung">
                <i class="fas fa-search me-2"></i> Cari Paket
            </button>
        </div>
        <small class="text-muted mt-2 d-block text-center">*Masukkan angka saja tanpa titik.</small>
    </div>

    <div class="loading-coffee" id="loading">
        <i class="fas fa-mug-hot fa-3x mb-3"></i>
        <h5 class="text-muted">Sedang meracik paket spesial...</h5>
    </div>

    <div id="resultArea" class="row g-4 justify-content-center mb-5" style="display: none;"></div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        function formatRupiah(angka) { return new Intl.NumberFormat('id-ID').format(angka); }

        $('#btnHitung').click(function() {
            let budget = $('#budgetInput').val();
            let resultArea = $('#resultArea');
            let loading = $('#loading');

            if(budget == '' || budget < 5000) {
                alert('Minimal budget Rp 5.000 ya kak!');
                return;
            }

            resultArea.hide().html('');
            loading.fadeIn();

            setTimeout(function() {
                $.ajax({
                    url: '<?= site_url('kalkulator/hitung') ?>',
                    type: 'POST',
                    dataType: 'json',
                    data: { budget: budget },
                    success: function(response) {
                        loading.hide();
                        
                        if(response.status == 'error' || response.status == 'empty') {
                            resultArea.html(`
                                <div class="col-md-8 text-center fade-in">
                                    <div class="alert alert-warning border-0 shadow-sm py-4">
                                        <i class="fas fa-wallet fa-3x mb-3 text-warning"></i>
                                        <h5>${response.message}</h5>
                                    </div>
                                </div>
                            `).fadeIn();
                        } else {
                            let html = '';
                            
                            $.each(response.data, function(key, paket) {
                                let itemsHtml = '';
                                $.each(paket.items, function(i, item) {
                                    itemsHtml += `
                                        <li>
                                            <span class="text-truncate me-2"><i class="fas fa-check text-success small me-1"></i> ${item.nama_menu}</span>
                                            <span class="fw-bold text-secondary">${formatRupiah(item.harga)}</span>
                                        </li>`;
                                });

                                // STYLING WARNA KARTU
                                let headerClass = 'bg-light text-dark';
                                
                                // 1. Anak Kos (Oranye/Kuning Pucat - Kesan Survival)
                                if(key === 'anakkos') headerClass = 'bg-warning bg-opacity-75 text-dark';
                                
                                // 2. Jomblo (Abu-abu - Kesan Netral/Cool)
                                if(key === 'jomblo') headerClass = 'bg-secondary text-white';
                                
                                // 3. PDKT (Pink - Kesan Manis/Romantis Awal)
                                if(key === 'pdkt') headerClass = 'bg-danger bg-opacity-50 text-white';
                                
                                // 4. Bucin Akut (Merah Maroon/Hati - Kesan Cinta Mati)
                                if(key === 'bucin') headerClass = 'bg-danger text-white';
                                
                                // 5. Keluarga (Hijau - Kesan Ramai/Fresh)
                                if(key === 'keluarga') headerClass = 'bg-success text-white';
                                
                                // 6. DPR (Emas/Kuning - Kesan Mewah)
                                if(key === 'dpr') headerClass = 'bg-warning text-dark';

                                html += `
                                    <div class="col-md-6 col-lg-4 d-flex align-items-stretch">
                                        <div class="package-card w-100 d-flex flex-column">
                                            <div class="pkg-header ${headerClass}">
                                                <h5 class="fw-bold mb-1">${paket.nama_paket}</h5>
                                                <small class="opacity-75">${paket.deskripsi}</small>
                                            </div>
                                            <div class="pkg-body flex-grow-1">
                                                <div class="d-flex justify-content-between mb-3 align-items-center">
                                                    <span class="badge bg-light text-dark border">
                                                        <i class="fas fa-utensils me-1"></i> ${paket.items.length} Item
                                                    </span>
                                                    <span class="badge bg-success bg-opacity-10 text-success">
                                                        Sisa Rp ${formatRupiah(paket.sisa)}
                                                    </span>
                                                </div>
                                                <ul class="list-unstyled mb-0 menu-item-list menu-scroll-area">
                                                    ${itemsHtml}
                                                </ul>
                                            </div>
                                            <div class="pkg-footer d-flex justify-content-between align-items-center">
                                                <div class="fw-bold fs-5 text-success">Rp ${formatRupiah(paket.total)}</div>
                                                <a href="<?= site_url('booking') ?>" class="btn btn-sm btn-outline-success fw-bold rounded-pill">Pesan Ini</a>
                                            </div>
                                        </div>
                                    </div>`;
                            });
                            resultArea.html(html).fadeIn();
                        }
                    },
                    error: function() {
                        loading.hide();
                        alert('Terjadi kesalahan sistem.');
                    }
                });
            }, 800);
        });
    });
</script>