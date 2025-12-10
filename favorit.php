<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fatouris - Favorit</title>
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
        
        /* Favorites Section */
        .favorites-section {
            margin-top: 40px;
        }
        
        .favorites-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }
        
        .favorite-item {
            background: var(--white);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
        }
        
        .favorite-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .favorite-item img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            display: block;
        }
        
        .favorite-info {
            padding: 20px;
        }
        
        .favorite-name {
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 10px;
            font-size: 18px;
        }
        
        .favorite-category {
            font-size: 14px;
            color: var(--text);
            background: #f1f5f9;
            padding: 5px 12px;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 15px;
        }
        
        .remove-favorite {
            background: #ef4444;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            transition: var(--transition);
            width: 100%;
            font-weight: 600;
        }
        
        .remove-favorite:hover {
            background: #dc2626;
            transform: translateY(-2px);
        }
        
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            color: #64748b;
            grid-column: 1 / -1;
        }
        
        .empty-state i {
            font-size: 80px;
            margin-bottom: 30px;
            color: #cbd5e1;
        }
        
        .empty-state h3 {
            font-size: 28px;
            margin-bottom: 15px;
            color: #475569;
        }
        
        .empty-state p {
            font-size: 18px;
            margin-bottom: 30px;
        }
        
        .btn-explore {
            background: var(--secondary);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: var(--transition);
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-explore:hover {
            background: var(--primary);
            transform: translateY(-2px);
        }
        
        /* Notification */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--primary);
            color: white;
            padding: 15px 25px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            z-index: 1000;
            transform: translateX(150%);
            transition: transform 0.3s ease;
            font-weight: 600;
        }
        
        .notification.show {
            transform: translateX(0);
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
            
            .favorites-grid {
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
        }
        
        @media (max-width: 576px) {
            .hero {
                padding: 60px 0 40px;
            }
            
            .hero-title {
                font-size: 28px;
            }
            
            .favorites-grid {
                grid-template-columns: 1fr;
            }
            
            .content {
                padding: 20px;
            }
            
            .section-title {
                font-size: 26px;
            }
            
            .empty-state i {
                font-size: 60px;
            }
            
            .empty-state h3 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <!-- Notification -->
    <div class="notification" id="notification"></div>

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
                    <li><a href="destinasi.php">DESTINASI</a></li>
                    <li><a href="favorit.php" class="active">FAVORIT</a></li>
                </ul>
            </nav>
        </div>
    </header>
    
    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Destinasi Favorit Anda</h1>
                <p class="hero-subtitle">Kumpulan Tempat Impian Anda</p>
                <p class="hero-description">Lihat dan kelola semua destinasi yang telah Anda tandai sebagai favorit untuk perjalanan mendatang.</p>
            </div>
        </div>
    </section>
    
    <!-- Main Content -->
    <div class="container">
        <div class="main-content">
            <div class="content">
                <h2 class="section-title">Daftar Favorit</h2>
                <p>Berikut adalah destinasi yang telah Anda tambahkan ke favorit:</p>
                
                <div class="favorites-section">
                    <div class="favorites-grid" id="favorites-container">
                        <!-- Favorites will be loaded here by JavaScript -->
                    </div>
                </div>
            </div>
        </div>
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
        // Favorites System
        class FavoritesManager {
            constructor() {
                this.favorites = this.loadFavorites();
                this.init();
            }

            loadFavorites() {
                const stored = localStorage.getItem('fatouris-favorites');
                return stored ? JSON.parse(stored) : [];
            }

            saveFavorites() {
                localStorage.setItem('fatouris-favorites', JSON.stringify(this.favorites));
            }

            init() {
                this.renderFavorites();
            }

            renderFavorites() {
                const container = document.getElementById('favorites-container');
                
                if (this.favorites.length === 0) {
                    container.innerHTML = `
                        <div class="empty-state">
                            <i class="far fa-heart"></i>
                            <h3>Belum Ada Favorit</h3>
                            <p>Anda belum menambahkan destinasi apapun ke favorit.</p>
                            <a href="destinasi.html" class="btn-explore">Jelajahi Destinasi</a>
                        </div>
                    `;
                    return;
                }

                container.innerHTML = this.favorites.map(fav => `
                    <div class="favorite-item">
                        <img src="${fav.image}" alt="${fav.name}">
                        <div class="favorite-info">
                            <div class="favorite-name">${fav.name}</div>
                            <div class="favorite-category">${fav.category}</div>
                            <button class="remove-favorite" data-id="${fav.id}">Hapus dari Favorit</button>
                        </div>
                    </div>
                `).join('');

                // Add event listeners to remove buttons
                container.querySelectorAll('.remove-favorite').forEach(btn => {
                    btn.addEventListener('click', () => {
                        this.removeFavorite(btn.getAttribute('data-id'));
                    });
                });
            }

            removeFavorite(id) {
                this.favorites = this.favorites.filter(fav => fav.id !== id);
                this.saveFavorites();
                this.showNotification('Destinasi dihapus dari favorit!');
                this.renderFavorites();
            }

            showNotification(message) {
                const notification = document.getElementById('notification');
                notification.textContent = message;
                notification.classList.add('show');

                setTimeout(() => {
                    notification.classList.remove('show');
                }, 3000);
            }
        }

        // Initialize favorites system
        const favoritesManager = new FavoritesManager();
    </script>
</body>
</html>