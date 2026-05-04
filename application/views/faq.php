<style>
    .page-header { background-color: var(--primary-color); color: white; padding: 60px 0; text-align: center; margin-bottom: 40px; }
    .faq-container { max-width: 900px; margin: 0 auto; background: white; padding: 40px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
    .category-title { color: var(--primary-color); font-weight: bold; margin-top: 30px; margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px; }
    .accordion-button:not(.collapsed) { color: var(--primary-color); background-color: transparent; box-shadow: none; }
    .accordion-button { box-shadow: none; }
    .contact-box { background-color: #e9ecef; border-radius: 10px; padding: 30px; text-align: center; margin-top: 50px; }
</style>

<div class="page-header">
    <div class="container">
        <h1 class="fw-bold">FAQ</h1>
        <p class="lead">Pertanyaan umum seputar layanan kami.</p>
    </div>
</div>

<div class="container mb-5">
    <div class="faq-container">
        <?php if(!empty($faq_list)): $idx = 0; foreach($faq_list as $kategori => $faqs): ?>
            <h5 class="category-title"><i class="fas fa-bookmark me-2"></i> <?= $kategori ?></h5>
            <div class="accordion accordion-flush mb-4" id="faq<?= md5($kategori) ?>">
                <?php foreach($faqs as $item): $idx++; ?>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="h<?= $item->id ?>">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#c<?= $item->id ?>">
                            <?= $idx ?>. <?= $item->pertanyaan ?>
                        </button>
                    </h2>
                    <div id="c<?= $item->id ?>" class="accordion-collapse collapse" data-bs-parent="#faq<?= md5($kategori) ?>">
                        <div class="accordion-body"><?= nl2br($item->jawaban) ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; else: ?>
            <div class="text-center py-5">Belum ada data FAQ.</div>
        <?php endif; ?>
    </div>
    <div class="contact-box">
        <h5 class="fw-bold mb-3">Masih punya pertanyaan?</h5>
        <a href="https://wa.me/6282116026023" target="_blank" class="btn btn-success rounded-pill px-4">Hubungi Kami</a>
    </div>
</div>