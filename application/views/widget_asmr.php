<style>
    /* Tombol Floating Utama */
    .asmr-trigger {
        position: fixed; bottom: 30px; left: 30px; width: 60px; height: 60px;
        background: var(--primary-color); border-radius: 50%; color: white;
        display: flex; align-items: center; justify-content: center; font-size: 1.5rem;
        cursor: pointer; box-shadow: 0 4px 15px rgba(46, 90, 28, 0.4); z-index: 10000; /* Z-Index Tinggi */
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 2px solid rgba(255,255,255,0.2);
    }
    .asmr-trigger:hover { transform: scale(1.1) rotate(15deg); background: var(--secondary-color); }
    .asmr-trigger.playing::after {
        content: ''; position: absolute; top: -5px; left: -5px; right: -5px; bottom: -5px;
        border-radius: 50%; border: 2px solid var(--primary-color); animation: ripple 1.5s infinite; z-index: -1;
    }
    @keyframes ripple { 0% { transform: scale(1); opacity: 0.8; } 100% { transform: scale(1.6); opacity: 0; } }

    /* Panel Player */
    .asmr-panel {
        position: fixed; bottom: 100px; left: 30px; width: 280px;
        background: rgba(20, 20, 20, 0.95); backdrop-filter: blur(15px);
        border-radius: 20px; padding: 20px; color: white; z-index: 10000; /* Z-Index Tinggi */
        border: 1px solid rgba(255,255,255,0.1); box-shadow: 0 10px 40px rgba(0,0,0,0.5);
        transform: translateY(20px) scale(0.9); opacity: 0; pointer-events: none;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); display: block;
    }
    .asmr-panel.active { transform: translateY(0) scale(1); opacity: 1; pointer-events: all; }

    .asmr-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 10px; }
    
    /* Visualizer */
    .visualizer { display: flex; align-items: flex-end; height: 20px; gap: 3px; }
    .bar { width: 4px; background: var(--secondary-color); border-radius: 2px; height: 5px; transition: height 0.1s; }
    .playing .bar { animation: equalizer 1s infinite; }
    @keyframes equalizer { 0% { height: 5px; } 50% { height: 20px; } 100% { height: 5px; } }
    .bar:nth-child(1) { animation-duration: 0.8s; } .bar:nth-child(2) { animation-duration: 1.1s; } .bar:nth-child(3) { animation-duration: 0.9s; } .bar:nth-child(4) { animation-duration: 1.2s; }

    /* Sound Option */
    .sound-option {
        display: flex; align-items: center; padding: 12px; margin-bottom: 8px;
        background: rgba(255,255,255,0.05); border-radius: 12px; cursor: pointer;
        transition: all 0.2s; border: 1px solid transparent; position: relative;
    }
    .sound-option:hover { background: rgba(255,255,255,0.15); transform: translateX(5px); }
    .sound-option:active { transform: scale(0.98); }
    .sound-option.active { background: rgba(46, 90, 28, 0.4); border-color: var(--primary-color); color: #a8e6cf; }
    .sound-icon { width: 30px; text-align: center; margin-right: 10px; font-size: 1.2rem; }

    .volume-control { margin-top: 15px; display: flex; align-items: center; gap: 10px; font-size: 0.8rem; color: #aaa; }
    .volume-slider { flex-grow: 1; height: 4px; -webkit-appearance: none; background: rgba(255,255,255,0.2); border-radius: 2px; outline: none; }
    .volume-slider::-webkit-slider-thumb { -webkit-appearance: none; width: 12px; height: 12px; border-radius: 50%; background: var(--secondary-color); cursor: pointer; }
    .btn-close-asmr { background: none; border: none; color: #aaa; font-size: 1.2rem; cursor: pointer; }
    .btn-close-asmr:hover { color: white; }
</style>

<div class="asmr-trigger" id="asmrBtn" title="Buka Player">
    <i class="fas fa-headphones-alt"></i>
</div>

<div class="asmr-panel" id="asmrPanel">
    <div class="asmr-header">
        <div class="d-flex align-items-center">
            <div class="visualizer me-2" id="visualizer"><div class="bar"></div><div class="bar"></div><div class="bar"></div><div class="bar"></div></div>
            <small class="fw-bold text-uppercase ls-1">Ambience</small>
        </div>
        <button class="btn-close-asmr" id="closeAsmr"><i class="fas fa-times"></i></button>
    </div>

    <div class="sound-list">
        <div class="sound-option" id="btn-rain" onclick="playAudio('rain', this)">
            <div class="sound-icon"><i class="fas fa-cloud-rain"></i></div>
            <div>
                <div class="fw-bold" style="font-size: 0.9rem;">Hujan Deras</div>
                <div style="font-size: 0.7rem; opacity: 0.7;">Suara alam menenangkan</div>
            </div>
        </div>

        <div class="sound-option" id="btn-cafe" onclick="playAudio('cafe', this)">
            <div class="sound-icon"><i class="fas fa-mug-hot"></i></div>
            <div>
                <div class="fw-bold" style="font-size: 0.9rem;">Suasana Cafe</div>
                <div style="font-size: 0.7rem; opacity: 0.7;">Keramaian pengunjung</div>
            </div>
        </div>

        <div class="sound-option" id="btn-nature" onclick="playAudio('nature', this)">
            <div class="sound-icon"><i class="fas fa-tree"></i></div>
            <div>
                <div class="fw-bold" style="font-size: 0.9rem;">Hutan Merapi</div>
                <div style="font-size: 0.7rem; opacity: 0.7;">Burung & angin sepoi</div>
            </div>
        </div>
    </div>

    <div class="volume-control">
        <i class="fas fa-volume-down"></i>
        <input type="range" min="0" max="100" value="70" class="volume-slider" id="volSlider">
        <i class="fas fa-volume-up"></i>
    </div>
    
    <div class="text-center mt-3">
        <button class="btn btn-sm btn-outline-light rounded-pill px-3" onclick="stopAudio()" style="font-size: 0.75rem;">
            <i class="fas fa-stop me-1"></i> Matikan Suara
        </button>
    </div>
</div>

<audio id="audio-rain" loop preload="none" src="<?= base_url('assets/audio/hujan.mp3') ?>"></audio>
<audio id="audio-cafe" loop preload="none" src="<?= base_url('assets/audio/cafe.mp3') ?>"></audio>
<audio id="audio-nature" loop preload="none" src="<?= base_url('assets/audio/alam.mp3') ?>"></audio>

<script>
    // Pastikan script ini berjalan setelah DOM siap
    document.addEventListener("DOMContentLoaded", function() {
        
        let currentAudio = null;
        const asmrBtn = document.getElementById('asmrBtn');
        const asmrPanel = document.getElementById('asmrPanel');
        const closeAsmr = document.getElementById('closeAsmr');
        const visualizer = document.getElementById('visualizer');
        const volSlider = document.getElementById('volSlider');

        // Debugging: Cek apakah elemen ada
        if(!asmrBtn) console.error("Tombol ASMR tidak ditemukan!");

        // Toggle Panel
        asmrBtn.addEventListener('click', () => {
            asmrPanel.classList.toggle('active');
        });

        closeAsmr.addEventListener('click', () => {
            asmrPanel.classList.remove('active');
        });

        // Jadikan fungsi playAudio global agar bisa dipanggil onclick
        window.playAudio = function(type, element) {
            console.log("Mencoba memutar: " + type); // Debug log

            // 1. Matikan audio sebelumnya
            if (currentAudio) {
                currentAudio.pause();
            }

            // 2. Reset UI (Hapus class active dari semua tombol)
            document.querySelectorAll('.sound-option').forEach(el => el.classList.remove('active'));
            
            // 3. Ambil Element Audio
            const audioId = 'audio-' + type;
            const newAudio = document.getElementById(audioId);
            
            if (newAudio) {
                // Debugging Path: Cek apakah path benar
                console.log("Source Audio: " + newAudio.src);

                newAudio.volume = volSlider.value / 100;
                
                // Coba Mainkan
                const playPromise = newAudio.play();
                
                if (playPromise !== undefined) {
                    playPromise.then(_ => {
                        // BERHASIL DIPUTAR
                        console.log("Audio berhasil diputar!");
                        
                        currentAudio = newAudio;
                        
                        // Update Tampilan Jadi Aktif
                        element.classList.add('active');
                        asmrBtn.classList.add('playing');
                        visualizer.classList.add('playing');
                        
                        const iconMap = {
                            'rain': 'fa-cloud-rain',
                            'cafe': 'fa-mug-hot',
                            'nature': 'fa-tree'
                        };
                        asmrBtn.innerHTML = `<i class="fas ${iconMap[type]}"></i>`;
                    })
                    .catch(error => {
                        // GAGAL DIPUTAR
                        console.error("Gagal putar audio:", error);
                        
                        // Tampilkan pesan error ke user
                        alert("Gagal memutar audio! \n\nKemungkinan penyebab:\n1. File '" + type + ".mp3' tidak ditemukan di folder assets/audio/.\n2. Nama file salah (harus huruf kecil semua).\n3. Browser memblokir autoplay.\n\nPath yang dicari: " + newAudio.src);
                    });
                }
            } else {
                alert("Error: Elemen audio ID '" + audioId + "' tidak ditemukan di HTML.");
            }
        };

        window.stopAudio = function() {
            if (currentAudio) {
                currentAudio.pause();
                currentAudio.currentTime = 0;
                currentAudio = null;
            }
            document.querySelectorAll('.sound-option').forEach(el => el.classList.remove('active'));
            asmrBtn.classList.remove('playing');
            visualizer.classList.remove('playing');
            asmrBtn.innerHTML = `<i class="fas fa-headphones-alt"></i>`;
        };

        volSlider.addEventListener('input', (e) => {
            if (currentAudio) {
                currentAudio.volume = e.target.value / 100;
            }
        });

        // Klik luar tutup panel
        document.addEventListener('click', (e) => {
            if (!asmrPanel.contains(e.target) && !asmrBtn.contains(e.target)) {
                asmrPanel.classList.remove('active');
            }
        });
    });
</script>