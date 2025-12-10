<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fatouris - Destinasi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1e3a8a;
            --secondary: #2563eb;
            --accent: #3b82f6;
            --light: #f0f8ff;
            --dark: #1e293b;
            --text: #334155;
            --white: #ffffff;
            --shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            --radius: 16px;
            --transition: all 0.3s ease;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', 'Segoe UI', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7ff 0%, #e6f0ff 100%);
            color: var(--text);
            line-height: 1.7;
            overflow-x: hidden;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Header Styles */
        header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: var(--white);
            padding: 25px 0;
            position: relative;
            overflow: hidden;
        }
        
        header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiB2aWV3Qm94PSIwIDAgMTAwIDEwMCIgcHJlc2VydmVBc3BlY3RSYXRpbz0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZGVmcz48cGF0dGVybiBpZD0icGF0dGVybiIgd2lkdGg9IjQwIiBoZWlnaHQ9IjQwIiBwYXR0ZXJuVW5pdHM9InVzZXJTcGFjZU9uVXNlIiBwYXR0ZXJuVHJhbnNmb3JtPSJyb3RhdGUoNDUpIj48cmVjdCB3aWR0aD0iMSIgaGVpZ2h0PSIxIiBmaWxsPSJyZ2JhKDI1NSwyNTUsMjU1LDAuMDUpIi8+PC9wYXR0ZXJuPjwvZGVmcz48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSJ1cmwoI3BhdHRlcm4pIi8+PC9zdmc+');
            opacity: 0.3;
        }
        
        .logo-section {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
            position: relative;
            z-index: 2;
        }
        
        .logo {
            font-size: 42px;
            font-weight: 800;
            letter-spacing: -1px;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.2);
            background: linear-gradient(to right, #ffffff, #e0f2fe);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .tagline {
            font-size: 18px;
            font-weight: 500;
            opacity: 0.9;
            max-width: 500px;
            text-align: right;
        }
        
        /* Navigation Styles */
        nav {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            padding: 15px 0;
            position: relative;
            z-index: 2;
            border-radius: 12px;
            margin-top: 10px;
        }
        
        .nav-menu {
            display: flex;
            list-style: none;
            justify-content: center;
        }
        
        .nav-menu li {
            margin: 0 20px;
            position: relative;
        }
        
        .nav-menu li:not(:last-child)::after {
            content: ":";
            position: absolute;
            right: -22px;
            color: rgba(255, 255, 255, 0.7);
            font-weight: bold;
            top: 0;
        }
        
        .nav-menu a {
            color: var(--white);
            text-decoration: none;
            font-weight: 600;
            font-size: 18px;
            transition: var(--transition);
            padding: 8px 20px;
            border-radius: 30px;
            position: relative;
            overflow: hidden;
        }
        
        .nav-menu a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            transition: var(--transition);
            z-index: -1;
        }
        
        .nav-menu a:hover::before, .nav-menu a.active::before {
            left: 0;
        }
        
        .nav-menu a:hover, .nav-menu a.active {
            transform: translateY(-2px);
        }
        
        /* Hero Section */
        .hero {
            padding: 80px 0 60px;
            text-align: center;
            position: relative;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiB2aWV3Qm94PSIwIDAgMTAwIDEwMCIgcHJlc2VydmVBc3BlY3RSYXRpbz0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZGVmcz48cGF0dGVybiBpZD0icGF0dGVybiIgd2lkdGg9IjQwIiBoZWlnaHQ9IjQwIiBwYXR0ZXJuVW5pdHM9InVzZXJTcGFjZU9uVXNlIiBwYXR0ZXJuVHJhbnNmb3JtPSJyb3RhdGUoNDUpIj48cmVjdCB3aWR0aD0iMSIgaGVpZ2h0PSIxIiBmaWxsPSJyZ2JhKDMwLCA2NCwgMTc1LCAwLjAzKSIvPjwvcGF0dGVybj48L2RlZnM+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgZmlsbD0idXJsKCNwYXR0ZXJuKSIvPjwvc3ZnPg==');
            opacity: 0.5;
        }
        
        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }
        
        .hero-title {
            font-size: 48px;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 20px;
            line-height: 1.2;
        }
        
        .hero-subtitle {
            font-size: 22px;
            color: var(--dark);
            margin-bottom: 30px;
            font-weight: 500;
        }
        
        .hero-description {
            font-size: 18px;
            color: var(--text);
            margin-bottom: 40px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        
        /* Main Content Styles */
        .main-content {
            margin: 60px 0;
        }
        
        .content {
            background: var(--white);
            padding: 40px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            transition: var(--transition);
        }
        
        .content:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .section-title {
            color: var(--primary);
            border-bottom: 3px solid var(--accent);
            padding-bottom: 15px;
            margin-bottom: 30px;
            font-size: 32px;
            font-weight: 700;
            position: relative;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            width: 80px;
            height: 3px;
            background: var(--secondary);
        }
        
        /* Category Tabs */
        .category-tabs {
            display: flex;
            margin-bottom: 30px;
            border-bottom: 2px solid #e2e8f0;
            flex-wrap: wrap;
        }
        
        .tab {
            padding: 15px 30px;
            background: none;
            border: none;
            font-size: 16px;
            font-weight: 600;
            color: #64748b;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            border-radius: 8px 8px 0 0;
        }
        
        .tab.active {
            color: var(--primary);
        }
        
        .tab.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 3px;
            background-color: var(--secondary);
        }
        
        .tab:hover {
            color: var(--primary);
            background: rgba(37, 99, 235, 0.05);
        }
        
        .category-content {
            display: none;
            animation: fadeIn 0.5s ease;
        }
        
        .category-content.active {
            display: block;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Image Gallery Styles */
        .image-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }
        
        .gallery-item {
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            background: var(--white);
        }
        
        .gallery-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.1) 100%);
            z-index: 1;
            opacity: 0;
            transition: var(--transition);
        }
        
        .gallery-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }
        
        .gallery-item:hover::before {
            opacity: 1;
        }
        
        .gallery-item img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
            transition: var(--transition);
        }
        
        .gallery-item:hover img {
            transform: scale(1.05);
        }
        
        .image-caption {
            padding: 20px;
            background-color: var(--white);
        }
        
        .destination-name {
            font-weight: 700;
            font-size: 20px;
            color: var(--primary);
            margin-bottom: 8px;
        }
        
        .destination-location {
            color: var(--text);
            font-size: 15px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }
        
        .destination-location i {
            margin-right: 8px;
            color: var(--accent);
        }
        
        .favorite-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255, 255, 255, 0.9);
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--text);
            font-size: 20px;
            transition: var(--transition);
            z-index: 2;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        
        .favorite-btn:hover, .favorite-btn.active {
            color: #ef4444;
            background: var(--white);
            transform: scale(1.1);
        }
        
        /* Footer Styles */
        footer {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: var(--white);
            padding: 60px 0 30px;
            margin-top: 80px;
            position: relative;
            overflow: hidden;
        }
        
        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiB2aWV3Qm94PSIwIDAgMTAwIDEwMCIgcHJlc2VydmVBc3BlY3RSYXRpbz0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZGVmcz48cGF0dGVybiBpZD0icGF0dGVybiIgd2lkdGg9IjQwIiBoZWlnaHQ9IjQwIiBwYXR0ZXJuVW5pdHM9InVzZXJTcGFjZU9uVXNlIiBwYXR0ZXJuVHJhbnNmb3JtPSJyb3RhdGUoNDUpIj48cmVjdCB3aWR0aD0iMSIgaGVpZ2h0PSIxIiBmaWxsPSJyZ2JhKDI1NSwyNTUsMjU1LDAuMDUpIi8+PC9wYXR0ZXJuPjwvZGVmcz48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSJ1cmwoI3BhdHRlcm4pIi8+PC9zdmc+');
            opacity: 0.2;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
            position: relative;
            z-index: 2;
        }
        
        .footer-section {
            margin-bottom: 30px;
        }
        
        .footer-section h3 {
            margin-bottom: 25px;
            font-size: 22px;
            position: relative;
            padding-bottom: 12px;
        }
        
        .footer-section h3::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 3px;
            background-color: var(--accent);
        }
        
        .contact-info p {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        
        .contact-info i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
            color: var(--accent);
        }
        
        .copyright {
            text-align: center;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            font-size: 15px;
            opacity: 0.8;
            position: relative;
            z-index: 2;
        }
        
        /* Responsive Styles */
        @media (max-width: 992px) {
            .hero-title {
                font-size: 38px;
            }
            
            .hero-subtitle {
                font-size: 20px;
            }
        }
        
        @media (max-width: 768px) {
            .logo-section {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .logo {
                margin-bottom: 10px;
            }
            
            .tagline {
                text-align: left;
            }
            
            .nav-menu {
                flex-wrap: wrap;
                gap: 10px;
            }
            
            .nav-menu li {
                margin: 5px 10px;
            }
            
            .nav-menu li:not(:last-child)::after {
                display: none;
            }
            
            .image-gallery {
                grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            }
            
            .hero-title {
                font-size: 32px;
            }
            
            .hero-subtitle {
                font-size: 18px;
            }
            
            .content {
                padding: 25px;
            }
            
            .category-tabs {
                justify-content: center;
            }
            
            .tab {
                padding: 12px 20px;
                font-size: 14px;
            }
        }
        
        @media (max-width: 576px) {
            .hero {
                padding: 60px 0 40px;
            }
            
            .hero-title {
                font-size: 28px;
            }
            
            .image-gallery {
                grid-template-columns: 1fr;
            }
            
            .content {
                padding: 20px;
            }
            
            .section-title {
                font-size: 26px;
            }
            
            .category-tabs {
                flex-direction: column;
                align-items: center;
            }
            
            .tab {
                width: 100%;
                text-align: center;
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <header>
        <div class="container">
            <div class="logo-section">
                <div class="logo">FATOURIS</div>
                <div class="tagline">Halo Pasqua Indonesia! FA Jettins di stili Unichemici</div>
            </div>
            
            <!-- Navigation -->
            <nav>
                <ul class="nav-menu">
                    <li><a href="home.php">HOME</a></li>
                    <li><a href="destinasi.php" class="active">DESTINASI</a></li>
                    <li><a href="favorit.php">FAVORIT</a></li>
                </ul>
            </nav>
        </div>
    </header>
    
    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Jelajahi Destinasi Wisata Indonesia</h1>
                <p class="hero-subtitle">Temukan Keindahan Nusantara</p>
                <p class="hero-description">Dari pegunungan yang megah hingga pantai yang menakjubkan, Indonesia menawarkan pengalaman wisata yang tak terlupakan.</p>
            </div>
        </div>
    </section>
    
    <!-- Main Content -->
    <div class="container">
        <div class="main-content">
            <div class="content">
                <h2 class="section-title">Kategori Destinasi</h2>
                <p>Pilih kategori destinasi yang ingin Anda jelajahi:</p>
                
                <div class="category-tabs">
                    <button class="tab active" data-category="wisata">Wisata Alam</button>
                    <button class="tab" data-category="gunung">Wisata Gunung</button>
                    <button class="tab" data-category="sejarah">Wisata Sejarah</button>
                    <button class="tab" data-category="kuliner">Wisata Kuliner</button>
                </div>
                
                <!-- Wisata Alam -->
        
                
                <!-- Wisata Gunung -->
                <div class="category-content" id="gunung-content">
                    <div class="image-gallery">
                        <div class="gallery-item">
                            <img src="https://images.unsplash.com/photo-1464822759849-e0e6cf0f12e7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80" alt="Gunung Bromo">
                            <button class="favorite-btn"><i class="far fa-heart"></i></button>
                            <div class="image-caption">
                                <div class="destination-name">Gunung Bromo</div>
                                <div class="destination-location"><i class="fas fa-map-marker-alt"></i> Jawa Timur</div>
                            </div>
                        
                
                <!-- Wisata Sejarah -->
                <div class="category-content" id="sejarah-content">
                    <div class="image-gallery">
                        <div class="gallery-item">
                            <img src="https://images.unsplash.com/photo-1589330273594-29ddecd5f5b8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80" alt="Candi Borobudur">
                            <button class="favorite-btn"><i class="far fa-heart"></i></button>
                            <div class="image-caption">
                                <div class="destination-name">Candi Borobudur</div>
                                <div class="destination-location"><i class="fas fa-map-marker-alt"></i> Magelang, Jawa Tengah</div>
                            </div>
                        </div>
                       
                
                <!-- Wisata Kuliner -->
                <div class="category-content" id="kuliner-content">
                    <div class="image-gallery">
                        <div class="gallery-item">
                            <img src="https://images.unsplash.com/photo-1599638158443-9f0ff6d29735?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80" alt="Gudeg Yogyakarta">
                            <button class="favorite-btn"><i class="far fa-heart"></i></button>
                            <div class="image-caption">
                                <div class="destination-name">Gudeg Yogyakarta</div>
                                <div class="destination-location"><i class="fas fa-map-marker-alt"></i> Yogyakarta</div>
                            </div>
                        
    
    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Kontak Kami</h3>
                    <div class="contact-info">
                        <p><i class="fas fa-envelope"></i> fatourishusiness@gmail.com</p>
                        <p><i class="fas fa-phone"></i> +62 21 1234 5678</p>
                        <p><i class="fas fa-map-marker-alt"></i> Jakarta, Indonesia</p>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h3>Layanan</h3>
                    <p>Tour Wisata Domestik</p>
                    <p>Tour Wisata Internasional</p>
                    <p>Paket Honeymoon</p>
                    <p>Paket Keluarga</p>
                </div>
                
                <div class="footer-section">
                    <h3>Perusahaan</h3>
                    <p>PT CUST SOMENIA</p>
                    <p>Fatouris Indonesia Internasional</p>
                    <p>Berpengalaman sejak 2010</p>
                </div>
            </div>
            
            <div class="copyright">
                <p>@copyright fatouris.indonesia.internasional</p>
            </div>
        </div>
    </footer>

    <script>
        // Tab functionality
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('.tab');
            const contents = document.querySelectorAll('.category-content');
            
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const category = this.getAttribute('data-category');
                    
                    // Remove active class from all tabs
                    tabs.forEach(t => t.classList.remove('active'));
                    // Add active class to clicked tab
                    this.classList.add('active');
                    
                    // Hide all content
                    contents.forEach(content => content.classList.remove('active'));
                    // Show selected content
                    document.getElementById(`${category}-content`).classList.add('active');
                });
            });
        });
    </script>
</body>
</html>