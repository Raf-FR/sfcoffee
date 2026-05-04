<style>
    .window-frame {
        /* Menggunakan Foto Alam Asli (Gunung) dari Unsplash */
        background: url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?q=80&w=800&auto=format&fit=crop') no-repeat center center;
        background-size: cover;
        border-radius: 20px;
        position: relative;
        overflow: hidden;
        height: 350px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.3);
        border: 8px solid #fff;
        transition: transform 0.3s;
    }
    .window-frame:hover { transform: scale(1.02); }

    /* Overlay Gelap (Biar tulisan terbaca) */
    .weather-overlay {
        position: absolute; top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(to bottom, rgba(0,0,0,0.1), rgba(0,0,0,0.5));
        z-index: 1; transition: background 1s;
    }

    /* Panel Kaca Info */
    .glass-panel {
        position: absolute; top: 20px; right: 20px; width: 160px;
        background: rgba(255, 255, 255, 0.2); 
        backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); 
        border-radius: 15px; padding: 15px;
        color: white; border: 1px solid rgba(255, 255, 255, 0.3); z-index: 10;
        text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    
    .temp-large { font-size: 2.5rem; font-weight: bold; margin-bottom: 0; text-shadow: 0 2px 4px rgba(0,0,0,0.3); }
    .weather-desc { font-size: 0.8rem; font-weight: 700; text-transform: uppercase; margin-bottom: 10px; letter-spacing: 1px; }
    .weather-detail { font-size: 0.75rem; display: flex; justify-content: space-between; margin-top: 4px; opacity: 0.9; }

    /* ANIMASI CUACA */
    /* Matahari */
    .sun {
        position: absolute; top: -40px; left: -40px; width: 120px; height: 120px;
        background: radial-gradient(circle, rgba(255,223,0,0.8) 0%, rgba(255,223,0,0) 70%);
        opacity: 0; transition: opacity 1s; z-index: 2;
        animation: sunPulse 4s infinite alternate;
    }
    @keyframes sunPulse { from { transform: scale(1); opacity: 0.6; } to { transform: scale(1.2); opacity: 0.8; } }

    /* Awan */
    .cloud {
        position: absolute; top: 20px; left: -120px; color: rgba(255,255,255,0.7);
        opacity: 0; z-index: 3; transition: opacity 1s;
    }
    .cloud i { font-size: 4rem; filter: drop-shadow(0 5px 5px rgba(0,0,0,0.2)); }
    .cloud.animate { animation: floatCloud 25s linear infinite; }
    @keyframes floatCloud { 0% { left: -120px; } 100% { left: 120%; } }

    /* Hujan (CSS Murni - Lebih Halus) */
    .rain {
        position: absolute; top: -100px; left: 0; width: 100%; height: 100%;
        opacity: 0; z-index: 4; pointer-events: none; transition: opacity 1s;
    }
    .rain i {
        position: absolute; background: rgba(255,255,255,0.6);
        width: 1px; height: 20px; top: 0;
        animation: rainDrop 0.7s linear infinite;
    }
    .rain.animate { opacity: 1; }
    
    /* Membuat banyak tetesan hujan via CSS */
    .rain i:nth-child(1) { left: 10%; animation-duration: 0.5s; animation-delay: 0.1s; }
    .rain i:nth-child(2) { left: 20%; animation-duration: 0.7s; animation-delay: 0.3s; }
    .rain i:nth-child(3) { left: 30%; animation-duration: 0.6s; animation-delay: 0.5s; }
    .rain i:nth-child(4) { left: 50%; animation-duration: 0.5s; animation-delay: 0.2s; }
    .rain i:nth-child(5) { left: 60%; animation-duration: 0.7s; animation-delay: 0.4s; }
    .rain i:nth-child(6) { left: 70%; animation-duration: 0.6s; animation-delay: 0.1s; }
    .rain i:nth-child(7) { left: 80%; animation-duration: 0.5s; animation-delay: 0.3s; }
    .rain i:nth-child(8) { left: 90%; animation-duration: 0.6s; animation-delay: 0.2s; }

    @keyframes rainDrop { from { top: -20px; } to { top: 100%; } }

    /* Tag Lokasi */
    .location-tag {
        position: absolute; bottom: 15px; left: 15px;
        background: rgba(0, 0, 0, 0.6); backdrop-filter: blur(4px);
        color: white; padding: 6px 15px;
        border-radius: 50px; font-size: 0.8rem; font-weight: bold; z-index: 10;
        border: 1px solid rgba(255,255,255,0.2);
    }
    .live-dot {
        display: inline-block; width: 8px; height: 8px; background: #ff4757;
        border-radius: 50%; margin-right: 6px; animation: blink 1.5s infinite;
    }
    @keyframes blink { 0% { opacity: 1; } 50% { opacity: 0.4; } 100% { opacity: 1; } }
</style>

<div class="window-frame" id="weatherWidget">
    <div class="weather-overlay" id="bgOverlay"></div>
    
    <div class="sun" id="sunAnim"></div>
    <div class="cloud" id="cloudAnim"><i class="fas fa-cloud"></i></div>
    
    <div class="rain" id="rainAnim">
        <i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i>
    </div>

    <div class="glass-panel">
        <div id="weatherIcon" class="mb-1"><i class="fas fa-spinner fa-spin fa-2x"></i></div>
        <div class="temp-large"><span id="tempVal">--</span>°</div>
        <div class="weather-desc" id="weatherText">Memuat...</div>
        <hr style="border-color: rgba(255,255,255,0.4); margin: 8px 0;">
        <div class="weather-detail"><span><i class="fas fa-wind me-1"></i>Angin</span> <span id="windVal">-</span> km/h</div>
        <div class="weather-detail"><span><i class="fas fa-tint me-1"></i>Lembab</span> <span id="humidVal">-</span>%</div>
    </div>

    <div class="location-tag"><span class="live-dot"></span> Deles Indah, Klaten</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const lat = -7.60; const lon = 110.45; // Koordinat Deles
    const apiUrl = `https://api.open-meteo.com/v1/forecast?latitude=${lat}&longitude=${lon}&current=temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m&timezone=Asia%2FBangkok`;

    fetch(apiUrl).then(res => res.json()).then(data => {
        const current = data.current;
        const code = current.weather_code;
        
        document.getElementById('tempVal').innerText = Math.round(current.temperature_2m);
        document.getElementById('windVal').innerText = current.wind_speed_10m;
        document.getElementById('humidVal').innerText = current.relative_humidity_2m;

        let iconClass = 'fa-sun'; let text = 'Cerah';
        
        // Reset state
        document.getElementById('sunAnim').style.opacity = '0';
        document.getElementById('cloudAnim').classList.remove('animate'); document.getElementById('cloudAnim').style.opacity = '0';
        document.getElementById('rainAnim').classList.remove('animate');

        // Logic Cuaca
        if (code <= 1) { 
            text = 'Cerah'; iconClass = 'fa-sun'; 
            document.getElementById('sunAnim').style.opacity = '1';
        } else if (code <= 3) {
            text = 'Berawan'; iconClass = 'fa-cloud-sun';
            document.getElementById('cloudAnim').classList.add('animate'); document.getElementById('cloudAnim').style.opacity = '1';
        } else if (code <= 67 || code >= 80) {
            text = 'Hujan'; iconClass = 'fa-cloud-rain';
            document.getElementById('rainAnim').classList.add('animate');
            document.getElementById('bgOverlay').style.background = 'rgba(0,0,0,0.4)'; // Gelapkan kalau hujan
        } else {
            text = 'Berkabut'; iconClass = 'fa-smog';
        }

        document.getElementById('weatherText').innerText = text;
        document.getElementById('weatherIcon').innerHTML = `<i class="fas ${iconClass} fa-2x"></i>`;
    }).catch(err => {
        document.getElementById('weatherText').innerText = 'Offline';
    });
});
</script>