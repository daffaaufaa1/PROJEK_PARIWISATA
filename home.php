<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fatouris - Home</title>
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
            padding: 15px 20px;
            position: relative;
            z-index: 2;
            border-radius: 12px;
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }
        
        .nav-menu {
            display: flex;
            list-style: none;
            justify-content: center;
            flex: 1;
            padding: 0 15px;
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
        
        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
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
        
        .sidebar {
            background: var(--white);
            padding: 30px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            transition: var(--transition);
        }
        
        .sidebar:hover {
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
            display: flex;
            flex-direction: column;
        }
        
        .gallery-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.3) 100%);
            z-index: 1;
            opacity: 0;
            transition: var(--transition);
        }
        
        .gallery-item:hover {
            transform: translateY(-15px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.25);
        }
        
        .gallery-item:hover::before {
            opacity: 1;
        }
        
        .gallery-item img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            display: block;
            transition: var(--transition);
        }
        
        .gallery-item:hover img {
            transform: scale(1.08);
        }
        
        .image-caption {
            padding: 25px;
            background-color: var(--white);
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        
        .destination-name {
            font-weight: 700;
            font-size: 20px;
            color: var(--primary);
            margin-bottom: 10px;
            line-height: 1.3;
        }
        
        .destination-location {
            color: var(--text);
            font-size: 14px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            transition: var(--transition);
        }

        .gallery-item:hover .destination-location {
            color: var(--secondary);
            font-weight: 500;
        }
        
        .destination-location i {
            margin-right: 8px;
            color: var(--accent);
            font-size: 16px;
        }
        
        .favorite-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255, 255, 255, 0.95);
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--text);
            font-size: 22px;
            transition: var(--transition);
            z-index: 2;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            backdrop-filter: blur(5px);
        }
        
        .favorite-btn:hover {
            background: var(--white);
            transform: scale(1.15);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        }
        
        .favorite-btn.active, .favorite-btn.active:hover {
            color: #ef4444;
            background: var(--white);
            transform: scale(1.15);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.3);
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
        
        /* Sidebar Content */
        .company-info {
            margin-bottom: 30px;
        }
        
        .company-info p {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .company-info i {
            margin-right: 15px;
            color: var(--accent);
            width: 24px;
            text-align: center;
            font-size: 18px;
        }
        
        .social-box {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            padding: 25px;
            border-radius: var(--radius);
            color: var(--white);
            margin-top: 25px;
            position: relative;
            overflow: hidden;
        }
        
        .social-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiB2aWV3Qm94PSIwIDAgMTAwIDEwMCIgcHJlc2VydmVBc3BlY3RSYXRpbz0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZGVmcz48cGF0dGVybiBpZD0icGF0dGVybiIgd2lkdGg9IjQwIiBoZWlnaHQ9IjQwIiBwYXR0ZXJuVW5pdHM9InVzZXJTcGFjZU9uVXNlIiBwYXR0ZXJuVHJhbnNmb3JtPSJyb3RhdGUoNDUpIj48cmVjdCB3aWR0aD0iMSIgaGVpZ2h0PSIxIiBmaWxsPSJyZ2JhKDI1NSwyNTUsMjU1LDAuMDUpIi8+PC9wYXR0ZXJuPjwvZGVmcz48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSJ1cmwoI3BhdHRlcm4pIi8+PC9zdmc+');
            opacity: 0.2;
        }
        
        .social-box h3 {
            margin-bottom: 20px;
            font-size: 22px;
            position: relative;
            z-index: 2;
        }
        
        .social-links {
            display: flex;
            flex-direction: column;
            gap: 15px;
            position: relative;
            z-index: 2;
        }
        
        .social-links a {
            color: var(--white);
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: var(--transition);
            padding: 12px 15px;
            border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(5px);
        }
        
        .social-links a:hover {
            background-color: rgba(255, 255, 255, 0.2);
            transform: translateX(10px);
        }
        
        .social-links i {
            margin-right: 12px;
            font-size: 20px;
            width: 24px;
            text-align: center;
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
            .content-grid {
                grid-template-columns: 1fr;
            }
            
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
            
            .content, .sidebar {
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
            
            .image-gallery {
                grid-template-columns: 1fr;
            }
            
            .content, .sidebar {
                padding: 20px;
            }
            
            .section-title {
                font-size: 26px;
            }
        }
        .logout-btn {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    color: #ffffff !important;
    border: none;
    padding: 12px 24px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 600;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
    margin-left: auto;
    margin-right: 0;
    white-space: nowrap;
}

.logout-btn:hover {
    background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
    color: #ffffff !important;
}

.logout-btn a {
    color: #ffffff !important;
    text-decoration: none !important;
    display: flex;
    align-items: center;
    gap: 8px;
}

.logout-btn a:hover {
    color: #ffffff !important;
}

        /* Search Bar Styles */
        .search-container {
            background: transparent;
            padding: 15px 0;
            position: relative;
            z-index: 2;
            margin: 15px 0;
            border-radius: 12px;
        }

        .search-wrapper {
            display: flex;
            gap: 10px;
            max-width: 600px;
            margin: 0 auto;
        }

        .search-input {
            flex: 1;
            padding: 12px 20px;
            border: 2px solid rgba(255, 255, 255, 0.8);
            border-radius: 30px;
            font-size: 16px;
            font-family: 'Poppins', sans-serif;
            transition: var(--transition);
            outline: none;
            background: rgba(255, 255, 255, 0.2);
            color: var(--white);
        }

        .search-input::placeholder {
            color: rgba(255, 255, 255, 0.8);
        }

        .search-input:focus {
            border-color: rgba(255, 255, 255, 1);
            background: rgba(255, 255, 255, 0.3);
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.2);
        }

        .search-btn {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.3) 0%, rgba(255, 255, 255, 0.2) 100%);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.8);
            padding: 12px 30px;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .search-btn:hover {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.4) 0%, rgba(255, 255, 255, 0.3) 100%);
            border-color: rgba(255, 255, 255, 1);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 255, 255, 0.3);
        }

        .no-results {
            text-align: center;
            padding: 40px 20px;
            color: var(--text);
            font-size: 18px;
        }

        /* Detail Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s ease;
        }

        .modal.show {
            display: flex;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .modal-content {
            background: var(--white);
            border-radius: var(--radius);
            max-width: 600px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideUp 0.3s ease;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        @keyframes slideUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-header {
            position: relative;
            height: 300px;
            overflow: hidden;
        }

        .modal-header img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .close-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(0, 0, 0, 0.6);
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-size: 24px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            z-index: 10;
        }

        .close-btn:hover {
            background: rgba(0, 0, 0, 0.9);
            transform: scale(1.1);
        }

        .modal-body {
            padding: 30px;
        }

        .modal-title {
            font-size: 28px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .modal-location {
            display: flex;
            align-items: center;
            color: var(--text);
            font-size: 16px;
            margin-bottom: 20px;
        }

        .modal-location i {
            margin-right: 8px;
            color: var(--accent);
            font-size: 18px;
        }

        .modal-description {
            color: var(--text);
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 30px;
            text-align: justify;
        }

        .modal-favorite-btn {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 16px;
        }

        .modal-favorite-btn:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
        }

        .modal-favorite-btn.active {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        }

        .modal-favorite-btn.active:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        }

        .gallery-item-clickable {
            cursor: pointer;
        }

        .gallery-item-clickable:hover {
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.25) !important;
        }
    </style>
</head>
<body>
    <!-- Notification -->
    <div class="notification" id="notification"></div>

    <!-- Detail Modal -->
    <div class="modal" id="detailModal">
        <div class="modal-content">
            <div class="modal-header">
                <img id="modalImage" src="" alt="Destinasi">
                <button class="close-btn" onclick="closeDetailModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <h2 class="modal-title" id="modalTitle"></h2>
                <div class="modal-location" id="modalLocation"></div>
                <p class="modal-description" id="modalDescription"></p>
                <button class="modal-favorite-btn" id="modalFavoriteBtn" onclick="toggleModalFavorite()">
                    <i class="far fa-heart"></i>
                    Tambah ke Favorit
                </button>
            </div>
        </div>
    </div>
    <header>
        <div class="container">
            <div class="logo-section">
                <div class="logo">FATOURIS</div>
                <div class="tagline">Halo FATOURIS Indonesia! FATOURIS SIAP MEMBANTU</div>
            </div>

            <!-- Search Bar -->
            <div class="search-container">
                <div class="search-wrapper">
                    <input 
                        type="text" 
                        class="search-input" 
                        id="searchInput" 
                        placeholder="Cari wisata di sini... (Nama atau lokasi)"
                    >
                    <button class="search-btn" onclick="handleSearch()">
                        <i class="fas fa-search"></i>
                        Cari
                    </button>
                </div>
            </div>
            
            <!-- Navigation -->
            <nav>
                <ul class="nav-menu">
                    <li><a href="home.php" class="active">HOME</a></li>
                    <li><a href="destinasi.php">DESTINASI</a></li>
                    <li><a href="favorit.php">FAVORIT</a></li>
                </ul>
                <button class="logout-btn"><a href="logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a></button>
            </nav>
        </div>
    </header>
    
    <!-- Main Content -->
    <div class="container">
        <div class="main-content">
            <div class="content-grid">
                <div class="content">
                    <h2 class="section-title">Destinasi Populer Indonesia</h2>
                    <p>FATOURIS WEB INTERNATIONAL TO TOUR WISATA INDONESIA</p>
                    
                    <div class="image-gallery">
                        <div class="gallery-item gallery-item-clickable" 
                             onclick="openDetailModal('bali', 'Pantai Kuta, Bali', 'Aceh, Indonesia', 'https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80', 'Pantai Kuta adalah salah satu pantai paling terkenal dan populer di Bali, Indonesia. Terletak di daerah Kuta, pantai ini menawarkan pasir putih yang lembut dan ombak yang sempurna untuk berselancar. Pantai Kuta dikenal dengan matahari terbenamnya yang indah dan pemandangan yang spektakuler. Di sekitar pantai terdapat berbagai restoran, kafe, dan toko-toko yang menjual souvenir. Pantai ini adalah destinasi wisata yang ideal untuk bersantai, berenang, dan menikmati keindahan alam Bali.')">
                            <img src="https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80" alt="Bali">
                            <button class="favorite-btn" data-id="bali" data-name="Pantai Kuta, Bali" data-category="Wisata Alam" data-image="https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80" onclick="event.stopPropagation()">
                                <i class="far fa-heart"></i>
                            </button>
                            <div class="image-caption">
                                <div class="destination-name">Pantai Kuta, Bali</div>
                                <div class="destination-location"><i class="fas fa-map-marker-alt"></i> Aceh, Indonesia</div>
                            </div>
                        </div>
                
                <div class="sidebar">
                    <h3 class="section-title">Informasi Perusahaan</h3>
                    <div class="company-info">
                        <p><i class="fas fa-building"></i> <strong>PT CUST SOMENIA</strong></p>
                        <p><i class="fas fa-map-marker-alt"></i> Jakarta, Indonesia</p>
                        <p><i class="fas fa-phone"></i> +62 21 1234 5678</p>
                        <p><i class="fas fa-envelope"></i> fatourishusiness@gmail.com</p>
                    </div>
                    </div>
                    
                    <div class="social-box">
                        <h3>Ikuti Kami</h3>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-instagram"></i> @fatouris_indo</a>
                            <a href="#"><i class="fab fa-facebook"></i> @fatouris_indonesia_internasional</a>
                            <a href="#"><i class="fab fa-twitter"></i> @fatouris_id</a>
                            <a href="#"><i class="fab fa-youtube"></i> Fatouris Indonesia</a>
                        </div>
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
                this.updateFavoriteButtons();
                this.setupEventListeners();
            }

            setupEventListeners() {
                // Favorite buttons
                document.querySelectorAll('.favorite-btn').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        this.toggleFavorite(btn);
                    });
                });
            }

            toggleFavorite(button) {
                const id = button.getAttribute('data-id');
                const name = button.getAttribute('data-name');
                const category = button.getAttribute('data-category');
                const image = button.getAttribute('data-image');

                const existingIndex = this.favorites.findIndex(fav => fav.id === id);

                if (existingIndex === -1) {
                    // Add to favorites
                    this.favorites.push({ id, name, category, image });
                    this.showNotification('Ditambahkan ke favorit!');
                    button.classList.add('active');
                    button.innerHTML = '<i class="fas fa-heart"></i>';
                } else {
                    // Remove from favorites
                    this.favorites.splice(existingIndex, 1);
                    this.showNotification('Dihapus dari favorit!');
                    button.classList.remove('active');
                    button.innerHTML = '<i class="far fa-heart"></i>';
                }

                this.saveFavorites();
            }

            updateFavoriteButtons() {
                document.querySelectorAll('.favorite-btn').forEach(btn => {
                    const id = btn.getAttribute('data-id');
                    const isFavorite = this.favorites.some(fav => fav.id === id);
                    
                    if (isFavorite) {
                        btn.classList.add('active');
                        btn.innerHTML = '<i class="fas fa-heart"></i>';
                    } else {
                        btn.classList.remove('active');
                        btn.innerHTML = '<i class="far fa-heart"></i>';
                    }
                });
            }

            showNotification(message) {
                const notification = document.getElementById('notification');
                notification.textContent = message;
                notification.classList.add('show');

                setTimeout(() => {
                    notification.classList.remove('show');
                }, 3000);
            }

            getFavorites() {
                return this.favorites;
            }

            removeFavorite(id) {
                this.favorites = this.favorites.filter(fav => fav.id !== id);
                this.saveFavorites();
                return true;
            }
        }

        // Initialize favorites system
        const favoritesManager = new FavoritesManager();

        // Search Functionality
        function handleSearch() {
            const searchQuery = document.getElementById('searchInput').value.toLowerCase().trim();
            const galleryItems = document.querySelectorAll('.gallery-item');
            let hasResults = false;

            // Reset semua item menjadi visible
            galleryItems.forEach(item => {
                const destinationName = item.querySelector('.destination-name').textContent.toLowerCase();
                const destinationLocation = item.querySelector('.destination-location').textContent.toLowerCase();
                
                // Jika query kosong, tampilkan semua
                if (searchQuery === '') {
                    item.style.display = 'block';
                    hasResults = true;
                } else if (destinationName.includes(searchQuery) || destinationLocation.includes(searchQuery)) {
                    // Jika cocok dengan nama atau lokasi, tampilkan
                    item.style.display = 'block';
                    hasResults = true;
                } else {
                    // Sembunyikan jika tidak cocok
                    item.style.display = 'none';
                }
            });

            // Tampilkan atau sembunyikan pesan "no results"
            let noResultsMsg = document.getElementById('noResultsMsg');
            if (!hasResults && searchQuery !== '') {
                if (!noResultsMsg) {
                    noResultsMsg = document.createElement('div');
                    noResultsMsg.id = 'noResultsMsg';
                    noResultsMsg.className = 'no-results';
                    document.querySelector('.image-gallery').parentElement.insertBefore(
                        noResultsMsg, 
                        document.querySelector('.image-gallery')
                    );
                }
                noResultsMsg.textContent = `Tidak ada hasil untuk "${searchQuery}"`;
                noResultsMsg.style.display = 'block';
            } else if (noResultsMsg) {
                noResultsMsg.style.display = 'none';
            }
        }

        // Real-time search saat user mengetik
        document.getElementById('searchInput').addEventListener('keyup', function(event) {
            if (event.key === 'Enter') {
                handleSearch();
            } else {
                handleSearch();
            }
        });

        // Reset search saat page load
        window.addEventListener('load', function() {
            document.getElementById('searchInput').value = '';
        });

        // Detail Modal Functions
        let currentModalDestinationId = null;

        function openDetailModal(id, name, location, image, description) {
            currentModalDestinationId = id;
            document.getElementById('modalImage').src = image;
            document.getElementById('modalTitle').textContent = name;
            document.getElementById('modalLocation').innerHTML = `<i class="fas fa-map-marker-alt"></i> ${location}`;
            document.getElementById('modalDescription').textContent = description;
            
            // Update favorite button state
            const isFavorite = favoritesManager.favorites.some(fav => fav.id === id);
            const modalFavBtn = document.getElementById('modalFavoriteBtn');
            if (isFavorite) {
                modalFavBtn.classList.add('active');
                modalFavBtn.innerHTML = '<i class="fas fa-heart"></i>Hapus dari Favorit';
            } else {
                modalFavBtn.classList.remove('active');
                modalFavBtn.innerHTML = '<i class="far fa-heart"></i>Tambah ke Favorit';
            }
            
            document.getElementById('detailModal').classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        function closeDetailModal() {
            document.getElementById('detailModal').classList.remove('show');
            document.body.style.overflow = 'auto';
            currentModalDestinationId = null;
        }

        function toggleModalFavorite() {
            if (!currentModalDestinationId) return;

            // Find the corresponding gallery item button
            const galleryBtn = document.querySelector(`.favorite-btn[data-id="${currentModalDestinationId}"]`);
            if (galleryBtn) {
                galleryBtn.click();
                
                // Update modal button
                const isFavorite = favoritesManager.favorites.some(fav => fav.id === currentModalDestinationId);
                const modalFavBtn = document.getElementById('modalFavoriteBtn');
                if (isFavorite) {
                    modalFavBtn.classList.add('active');
                    modalFavBtn.innerHTML = '<i class="fas fa-heart"></i>Hapus dari Favorit';
                } else {
                    modalFavBtn.classList.remove('active');
                    modalFavBtn.innerHTML = '<i class="far fa-heart"></i>Tambah ke Favorit';
                }
            }
        }

        // Close modal when clicking outside of modal content
        document.getElementById('detailModal').addEventListener('click', function(event) {
            if (event.target === this) {
                closeDetailModal();
            }
        });

        // Close modal on Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeDetailModal();
            }
        });
    </script>
</body>
</html>