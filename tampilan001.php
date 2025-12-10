<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FATOURIS - Website Pariwisata</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f0f8ff;
            color: #333;
            line-height: 1.6;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            position: relative;
        }
        
        header {
            background: linear-gradient(135deg, #1e5799 0%, #207cca 51%, #2989d8 100%);
            color: white;
            padding: 30px 40px;
            text-align: center;
        }
        
        .logo {
            font-size: 48px;
            font-weight: bold;
            letter-spacing: 3px;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .tagline {
            font-size: 24px;
            font-weight: 500;
            margin-bottom: 5px;
        }
        
        .main-content {
            padding: 40px;
            background-color: white;
        }
        
        .welcome-section {
            text-align: center;
            margin-bottom: 40px;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 8px;
            border-left: 5px solid #2989d8;
        }
        
        .welcome-title {
            font-size: 32px;
            color: #1e5799;
            margin-bottom: 15px;
        }
        
        .welcome-text {
            font-size: 18px;
            color: #555;
            margin-bottom: 10px;
        }
        
        .booking-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(to right, #f8f9fa, #e9ecef);
            padding: 30px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        
        .booking-info {
            flex: 1;
            padding-right: 30px;
        }
        
        .booking-title {
            font-size: 28px;
            color: #1e5799;
            margin-bottom: 15px;
        }
        
        .booking-desc {
            font-size: 18px;
            color: #555;
            margin-bottom: 20px;
        }
        
        .btn-book {
            display: inline-block;
            background: linear-gradient(to right, #2989d8, #1e5799);
            color: white;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            font-size: 18px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        
        .btn-book:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }
        
        .destination-image {
            flex: 1;
            text-align: center;
        }
        
        .destination-image img {
            max-width: 100%;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .features {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
        }
        
        .feature {
            flex: 1;
            text-align: center;
            padding: 20px;
            margin: 0 10px;
            background-color: #f8f9fa;
            border-radius: 8px;
            transition: transform 0.3s ease;
        }
        
        .feature:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .feature-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }
        
        .feature-title {
            font-size: 20px;
            color: #1e5799;
            margin-bottom: 10px;
        }
        
        .feature-desc {
            color: #666;
        }
        
        footer {
            background-color: #1e5799;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
        }
        
        @media (max-width: 768px) {
            .booking-section {
                flex-direction: column;
            }
            
            .booking-info {
                padding-right: 0;
                margin-bottom: 20px;
            }
            
            .features {
                flex-direction: column;
            }
            
            .feature {
                margin: 10px 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">FATOURIS</div>
            <div class="tagline">Website Pariwisata Indonesia</div>
        </header>
        
        <div class="main-content">
            <div class="welcome-section">
                <h2 class="welcome-title">Selamat Datang di FATOURIS</h2>
                <p class="welcome-text">Platform terpercaya untuk pemesanan tiket wisata di Indonesia</p>
                <p class="welcome-text">Khusus untuk wisatawan internasional yang ingin menjelajahi keindahan Indonesia</p>
            </div>
            
            <div class="booking-section">
                <div class="booking-info">
                    <h3 class="booking-title">Booking Tiket Wisata</h3>
                    <p class="booking-desc">Untuk pengguna dari luar negeri yang ingin berkunjung ke destinasi wisata Indonesia</p>
                    <a href="#" class="btn-book">BOOK NOW</a>
                </div>
                <div class="destination-image">
                    <img src="https://images.unsplash.com/photo-1552733407-5d5c46c3bb3b?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" alt="Destinasi Wisata Indonesia">
                </div>
            </div>
            
            <div class="features">
                <div class="feature">
                    <div class="feature-icon">🏝️</div>
                    <h3 class="feature-title">Destinasi Eksotis</h3>
                    <p class="feature-desc">Temukan tempat-tempat menakjubkan di seluruh Indonesia</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">🎫</div>
                    <h3 class="feature-title">Booking Mudah</h3>
                    <p class="feature-desc">Pesan tiket dan paket wisata dengan proses yang sederhana</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">🌍</div>
                    <h3 class="feature-title">Untuk Wisatawan Internasional</h3>
                    <p class="feature-desc">Layanan khusus untuk pengunjung dari luar negeri</p>
                </div>
            </div>
        </div>
        
        <footer>
            <p>&copy; 2025 FATOURIS - Website Pariwisata Indonesia. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>