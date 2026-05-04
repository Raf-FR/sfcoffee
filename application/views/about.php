<style>
    .about-section { padding: 60px 0; }
    .about-img-container { 
        position: relative; 
        border-radius: 20px; 
        overflow: hidden; 
        box-shadow: 0 15px 35px rgba(0,0,0,0.2); 
        border: 5px solid white; 
        background: #f8f9fa;
        min-height: 400px; 
    }
    .about-img-container img { 
        width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s; 
    }
    .about-img-container:hover img { transform: scale(1.05); }
    .about-highlight { 
        border-left: 4px solid #ffc107; padding-left: 15px; margin: 20px 0; 
        font-style: italic; color: #555; background: #fff; padding: 15px; 
        border-radius: 0 10px 10px 0; box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    .info-box { 
        background-color: #1a4d2e; color: white; padding: 25px; 
        border-radius: 15px; margin-top: 30px; 
    }
</style>

<div class="bg-light py-5 text-center mb-4">
    <div class="container">
        <h1 class="display-5 fw-bold" style="color: #1a4d2e;">Tentang Kami</h1>
        <p class="lead text-muted">Mengenal lebih dekat SF Coffee Klaten</p>
    </div>
</div>

<section class="container about-section">
    <div class="row align-items-center">
        <div class="col-lg-6 mb-4 mb-lg-0 animate__animated animate__fadeInLeft">
            <div class="about-img-container">
                <img src="<?= base_url('assets/img/about-logo.jpg') ?>" 
                     onerror="this.onerror=null; this.src='<?= base_url('assets/img/logo.jpg.jpeg') ?>'; this.onerror=function(){ this.src='<?= base_url('assets/img/logo_sf_cofffe.jpeg') ?>'; }" 
                     alt="Logo SF Coffee Kayu">
            </div>
        </div>

        <div class="col-lg-6 animate__animated animate__fadeInRight">
            <div class="ps-lg-4">
                <h2 class="fw-bold mb-4" style="color: #1a4d2e;">About Us – SF Coffee Klaten</h2>
                <p class="lead">SF Coffee hadir sebagai tempat bersantai dan menikmati kuliner khas Klaten yang berlokasi di kawasan wisata <strong>Deles Indah</strong>.</p>
                <p>Kami menyajikan beragam menu lezat dengan cita rasa autentik, porsi yang memuaskan, dan harga yang tetap ramah di kantong.</p>
                
                <div class="about-highlight">
                    "Suasana café yang berada di tengah alam sejuk membuat setiap kunjungan terasa lebih menyegarkan."
                </div>
                
                <div class="info-box shadow-sm">
                    <div class="row">
                        <div class="col-md-6 mb-3 mb-md-0 border-end border-secondary">
                            <h5 class="fw-bold mb-2 text-warning"><i class="far fa-clock me-2"></i> Jam Operasional</h5>
                            <p class="mb-0">Senin - Minggu<br>09.00 – 22.00 WIB</p>
                        </div>
                        <div class="col-md-6 ps-md-4">
                            <h5 class="fw-bold mb-2 text-warning"><i class="fab fa-whatsapp me-2"></i> Kontak Kami</h5>
                            <p class="mb-0">Reservasi & Info:<br>0821-1602-6023</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>