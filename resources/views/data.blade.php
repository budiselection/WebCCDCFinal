<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Pop-Up</title>
    <style>
        /* Dasar pop-up */
        .smart-popup {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 320px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            z-index: 1000;
            overflow: hidden;
            transform: translateY(100px);
            opacity: 0;
            transition: transform 0.5s ease, opacity 0.5s ease;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
        
        .smart-popup.active {
            transform: translateY(0);
            opacity: 1;
        }
        
        /* Header pop-up */
        .popup-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 20px;
            background: linear-gradient(135deg, #6e8efb, #a777e3);
            color: white;
        }
        
        .popup-title {
            font-weight: 600;
            font-size: 18px;
        }
        
        .popup-close {
            background: none;
            border: none;
            color: white;
            font-size: 20px;
            cursor: pointer;
            opacity: 0.8;
            transition: opacity 0.2s;
        }
        
        .popup-close:hover {
            opacity: 1;
        }
        
        /* Konten pop-up */
        .popup-content {
            padding: 20px;
        }
        
        .popup-message {
            margin-bottom: 16px;
            line-height: 1.5;
            color: #333;
        }
        
        /* Action pop-up */
        .popup-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        
        .popup-btn {
            padding: 8px 16px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.2s;
        }
        
        .popup-btn.primary {
            background: #6e8efb;
            color: white;
        }
        
        .popup-btn.secondary {
            background: #f5f5f5;
            color: #666;
        }
        
        .popup-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        /* Animasi micro-interaction */
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .pulse {
            animation: pulse 2s infinite;
        }
        
        /* Responsif */
        @media (max-width: 480px) {
            .smart-popup {
                width: 90%;
                right: 5%;
                left: 5%;
            }
        }
    </style>
</head>
<body>
    <!-- Contoh konten website -->
    <div style="padding: 20px; max-width: 800px; margin: 0 auto;">
        <h1>Website Contoh</h1>
        <p>Scroll ke bawah atau tunggu beberapa detik untuk melihat pop-up inovatif.</p>
        <div style="height: 120vh;"></div>
    </div>

    <!-- Struktur pop-up -->
    <div class="smart-popup" id="smartPopup">
        <div class="popup-header">
            <div class="popup-title">✨ Info Spesial!</div>
            <button class="popup-close" id="closePopup">×</button>
        </div>
        <div class="popup-content">
            <p class="popup-message">Hai! Kami punya penawaran spesial untuk Anda hari ini. Tertarik untuk mengetahui lebih lanjut?</p>
            <div class="popup-actions">
                <button class="popup-btn secondary" id="laterBtn">Nanti saja</button>
                <button class="popup-btn primary pulse" id="actionBtn">Ya, tentu!</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const popup = document.getElementById('smartPopup');
            const closeBtn = document.getElementById('closePopup');
            const laterBtn = document.getElementById('laterBtn');
            const actionBtn = document.getElementById('actionBtn');
            
            // Tampilkan pop-up setelah 3 detik atau saat user scroll
            setTimeout(showPopup, 3000);
            
            window.addEventListener('scroll', function() {
                if (window.scrollY > 200) {
                    showPopup();
                }
            });
            
            function showPopup() {
                popup.classList.add('active');
                // Hapus event listener setelah popup ditampilkan
                window.removeEventListener('scroll', arguments.callee);
            }
            
            // Tutup pop-up
            function closePopup() {
                popup.classList.remove('active');
            }
            
            closeBtn.addEventListener('click', closePopup);
            laterBtn.addEventListener('click', closePopup);
            
            // Action button
            actionBtn.addEventListener('click', function() {
                alert('Terima kasih! Anda akan diarahkan ke penawaran spesial.');
                closePopup();
            });
            
            // Tutup pop-up jika klik di luar
            document.addEventListener('click', function(e) {
                if (popup.classList.contains('active') && !popup.contains(e.target)) {
                    closePopup();
                }
            });
        });
    </script>
</body>
</html>



Lorem ipsum dolor sit amet consectetur adipisicing elit. Quam doloremque velit dolores rem cum, quia mollitia esse quisquam eos, porro impedit iure temporibus unde inventore dolorem accusantium pariatur? Incidunt, accusantium!
Vitae dolorum, debitis quaerat expedita ducimus ex sint ipsa. Quas, quis suscipit maiores amet tenetur, atque ex tempora commodi quo omnis cupiditate nobis nisi aperiam quae quod accusantium expedita ut.
Atque voluptate mollitia illo animi earum pariatur fuga iure a? Quisquam quaerat et ipsum totam quasi architecto, possimus odit assumenda! Provident, esse. Rerum accusamus laborum laboriosam voluptatibus ratione dolorem molestias.
Cupiditate culpa neque quis aperiam impedit nulla expedita assumenda, voluptatum sunt, quasi tenetur eos at vel quidem perspiciatis rerum excepturi commodi aliquam sequi atque rem suscipit. Sint praesentium nesciunt totam?
Aspernatur voluptas numquam, quibusdam, ullam veritatis earum autem ipsum in distinctio sint accusamus deleniti est repellendus reiciendis fugiat hic magnam? Voluptates ratione blanditiis sunt recusandae facere similique distinctio velit mollitia!
Provident quisquam architecto veritatis culpa maiores facere laborum saepe commodi reprehenderit id eligendi, ipsum alias quis hic quod quo. Ullam ab enim laborum ad necessitatibus, sint id repellendus animi nobis.
Eveniet vero eius ut doloremque quibusdam debitis, libero praesentium neque voluptate? Consectetur, optio. Rem quidem sit debitis, quibusdam ducimus modi earum? Deleniti harum natus ex repellendus quaerat sapiente similique error.
Nostrum aliquam saepe, enim deserunt odit incidunt rerum tempora impedit magnam, debitis id quis libero. Accusantium, iure saepe et laudantium consequatur consectetur repellendus corporis libero enim adipisci incidunt, eaque fugit!
A asperiores eaque aut! Pariatur nulla nisi, cupiditate expedita necessitatibus blanditiis error quo aut architecto tempore! Maxime a odio architecto! Perferendis ad similique voluptas quos reiciendis sunt reprehenderit blanditiis atque.
Mollitia, eligendi voluptate maiores ut tenetur expedita minus qui blanditiis dolor. Quos soluta molestias similique aspernatur laboriosam architecto illum quidem. Quos natus recusandae enim sed deleniti quaerat perferendis amet voluptatem.
