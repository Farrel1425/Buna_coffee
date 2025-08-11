<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BUNA COFFEE')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        :root {
            --primary-brown: #8B4513;
            --secondary-brown: #A0522D;
            --light-brown: #DEB887;
            --cream: #F5F5DC;
            --dark-brown: #654321;
            --coffee-gradient: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            --shadow-soft: 0 4px 20px rgba(139, 69, 19, 0.1);
            --shadow-hover: 0 8px 30px rgba(139, 69, 19, 0.2);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
            color: #333;
        }

        /* Modern Navbar */
        .navbar-custom {
            background: var(--coffee-gradient);
            backdrop-filter: blur(10px);
            box-shadow: var(--shadow-soft);
            padding: 0.5rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            border: none;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            color: white !important;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            text-decoration: none;
            padding: 0.5rem 0;
        }

        .navbar-brand:hover {
            color: white !important;
            text-decoration: none;
            transform: translateY(-2px);
        }

        .navbar-brand .logo-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            /* animation: steam 2s ease-in-out infinite alternate; */
        }

        .navbar-brand .coffee-icon {
            font-size: 1.5rem;
            animation: steam 2s ease-in-out infinite alternate;
        }

        @keyframes steam {
            0% { transform: translateY(0px) rotate(0deg); }
            100% { transform: translateY(-3px) rotate(5deg); }
        }

        .navbar-toggler {
            border: none !important;
            box-shadow: none !important;
            padding: 0.25rem 0.5rem;
            outline: none !important;
        }

        .navbar-toggler:focus {
            box-shadow: none !important;
            outline: none !important;
        }

        .navbar-toggler-icon {
            background-image: url('data:image/svg+xml,%3csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30"%3e%3cpath stroke="rgba%28255, 255, 255, 0.8%29" stroke-linecap="round" stroke-miterlimit="10" stroke-width="2" d="M4 7h22M4 15h22M4 23h22"/%3e%3c/svg%3e') !important;
        }

        .navbar-nav {
            align-items: center;
        }

        .nav-link-custom {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            padding: 0.6rem 1rem !important;
            border-radius: 20px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            margin: 0.2rem;
            border: none;
            background: transparent;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .nav-link-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.1);
            transition: left 0.3s ease;
        }

        .nav-link-custom:hover {
            color: white !important;
            background: rgba(255, 255, 255, 0.15);
            text-decoration: none;
            transform: translateY(-2px);
        }

        .nav-link-custom:hover::before {
            left: 100%;
        }

        .logout-btn {
            background: rgba(220, 53, 69, 0.8) !important;
            border: none !important;
            color: white !important;
            font-weight: 500;
            padding: 0.6rem 1rem !important;
            border-radius: 20px;
            transition: all 0.3s ease;
            margin: 0.2rem;
        }

        .logout-btn:hover {
            background: rgba(220, 53, 69, 1) !important;
            color: white !important;
            text-decoration: none !important;
            transform: translateY(-2px);
        }

        /* Cart Badge */
        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        /* Main Content */
        .main-content {
            padding: 2rem 0;
            min-height: calc(100vh - 140px);
        }

        /* Welcome Banner */
        .welcome-banner {
            background: var(--coffee-gradient);
            border-radius: 20px;
            padding: 2rem;
            color: white;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-soft);
            position: relative;
            overflow: hidden;
        }

        .welcome-banner::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 200px;
            height: 200px;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="40" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="2"/><circle cx="50" cy="50" r="30" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1.5"/><circle cx="50" cy="50" r="20" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></svg>') center/contain no-repeat;
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .welcome-text h2 {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .welcome-text p {
            opacity: 0.9;
            margin: 0;
        }

        /* Cards */
        .card-modern {
            border: none;
            border-radius: 15px;
            box-shadow: var(--shadow-soft);
            transition: all 0.3s ease;
            overflow: hidden;
            background: white;
        }

        .card-modern:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }

        .card-modern .card-body {
            padding: 1.5rem;
        }

        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .action-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: var(--shadow-soft);
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
            position: relative;
            overflow: hidden;
            border: none;
            cursor: pointer;
        }

        .action-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.8), transparent);
            transition: left 0.6s;
        }

        .action-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-hover);
            color: inherit;
            text-decoration: none;
        }

        .action-card:hover::before {
            left: 100%;
        }

        .action-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: block;
            background: var(--coffee-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .action-title {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--dark-brown);
        }

        .action-desc {
            color: #666;
            font-size: 0.9rem;
        }

        /* Alert Styles */
        .alert-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            border: 1px solid #b8dacc;
            color: #155724;
            border-radius: 10px;
        }

        .alert-danger {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            border: 1px solid #f1aeb5;
            color: #721c24;
            border-radius: 10px;
        }

        .alert-warning {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            border: 1px solid #ffd93d;
            color: #856404;
            border-radius: 10px;
        }

        .alert-info {
            background: linear-gradient(135deg, #d1ecf1 0%, #b8daff 100%);
            border: 1px solid #abdde5;
            color: #0c5460;
            border-radius: 10px;
        }

        /* Button Styles */
        .btn-primary {
            background: var(--coffee-gradient);
            border: none;
            border-radius: 10px;
            padding: 0.6rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.4rem;
            }

            .navbar-brand .logo-img {
                width: 30px;
                height: 30px;
            }

            .welcome-banner {
                padding: 1.5rem;
                text-align: center;
            }

            .quick-actions {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 1rem;
            }

            .action-card {
                padding: 1rem;
            }

            .action-icon {
                font-size: 2.5rem;
            }

            .main-content {
                padding: 1rem 0;
            }
        }

        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Footer */
        .footer-custom {
            background: var(--dark-brown);
            color: white;
            text-align: center;
            padding: 1.5rem 0;
            margin-top: 3rem;
        }

        /* Notification Toast */
        .toast-custom {
            background: var(--coffee-gradient);
            color: white;
            border: none;
            border-radius: 10px;
        }

        /* Breadcrumb */
        .breadcrumb-custom {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 0.5rem 1rem;
            margin-bottom: 1rem;
        }

        .breadcrumb-custom .breadcrumb-item a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
        }

        .breadcrumb-custom .breadcrumb-item.active {
            color: white;
        }

        /* Table Styles */
        .table-modern {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: var(--shadow-soft);
        }

        .table-modern th {
            background: var(--coffee-gradient);
            color: white;
            border: none;
            font-weight: 600;
            padding: 1rem;
        }

        .table-modern td {
            border: none;
            padding: 1rem;
            border-bottom: 1px solid #eee;
        }

        /* Form Styles */
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-brown);
            box-shadow: 0 0 0 0.2rem rgba(139, 69, 19, 0.1);
        }

        /* Pagination */
        .pagination {
            justify-content: center;
            margin-top: 2rem;
        }

        .page-link {
            border-radius: 8px;
            margin: 0 2px;
            border: none;
            color: var(--primary-brown);
            padding: 0.75rem 1rem;
        }

        .page-link:hover {
            background: var(--coffee-gradient);
            color: white;
        }

        .page-item.active .page-link {
            background: var(--coffee-gradient);
            border-color: var(--primary-brown);
        }
    </style>
    <style>
    :root {
        --primary-brown: #8B4513;
        --secondary-brown: #A0522D;
        --light-brown: #DEB887;
        --cream: #F5F5DC;
        --dark-brown: #654321;
        --coffee-gradient: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
        --success-color: #28a745;
        --success-hover: #218838;
        --danger-color: #ef4444;
        --text-primary: #2d1810;
        --text-secondary: #6b4423;
        --bg-card: #ffffff;
        --shadow-soft: 0 4px 20px rgba(139, 69, 19, 0.1);
        --shadow-md: 0 8px 25px rgba(139, 69, 19, 0.15);
        --shadow-hover: 0 12px 35px rgba(139, 69, 19, 0.25);
        --border-radius: 15px;
        --coffee-light: rgba(139, 69, 19, 0.1);
        --coffee-border: rgba(139, 69, 19, 0.2);
    }

    body {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        min-height: 100vh;
        font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    .hero-section {
        background: var(--coffee-gradient);
        padding: 3rem 0;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        border-radius: 0 0 30px 30px;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        right: -100px;
        width: 300px;
        height: 300px;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="40" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="2"/><circle cx="50" cy="50" r="30" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1.5"/><circle cx="50" cy="50" r="20" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></svg>') center/contain no-repeat;
        animation: rotate 20s linear infinite;
    }

    @keyframes rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .hero-title {
        color: white;
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        text-shadow: 0 3px 6px rgba(0, 0, 0, 0.3);
        position: relative;
        z-index: 2;
    }

    .hero-subtitle {
        color: rgba(255, 255, 255, 0.9);
        font-size: 1.1rem;
        font-weight: 400;
        position: relative;
        z-index: 2;
    }

    .card-img-container {
        position: relative;
        overflow: hidden;
        height: 220px;
        border-radius: var(--border-radius) var(--border-radius) 0 0;
        background-color: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .img-fixed {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        border-radius: 0;
        transition: transform 0.3s ease;
        display: block;
    }

    .img-placeholder {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, var(--cream) 0%, var(--light-brown) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--dark-brown);
        font-size: 1.2rem;
        font-weight: 500;
        flex-direction: column;
        gap: 0.5rem;
    }

    .img-placeholder i {
        font-size: 2rem;
        color: var(--primary-brown);
    }

    .card {
        border: none;
        border-radius: var(--border-radius);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        background: var(--bg-card);
        box-shadow: var(--shadow-soft);
        overflow: hidden;
        position: relative;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .card:hover {
        transform: translateY(-10px);
        box-shadow: var(--shadow-hover);
        border-color: var(--coffee-border);
    }

    .card:hover .img-fixed {
        transform: scale(1.08);
    }

    .card-body {
        padding: 1.75rem;
        position: relative;
        display: flex;
        flex-direction: column;
        flex: 1;
        gap: 1rem;
    }

    .card-title {
        font-size: 1.35rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0;
        line-height: 1.3;
        min-height: 2.6em;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .card-text {
        color: var(--text-secondary);
        line-height: 1.6;
        margin: 0;
        font-size: 0.95rem;
        flex: 1;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 4.5em;
    }

    .card-price {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--primary-brown);
        margin: 0;
        text-align: center;
        padding: 0.75rem 0;
        background: linear-gradient(135deg, var(--coffee-light) 0%, rgba(160, 82, 45, 0.1) 100%);
        border-radius: 10px;
        border: 1px solid var(--coffee-border);
        position: relative;
        overflow: hidden;
    }

    .card-price::before {
        content: '☕';
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1.2rem;
        opacity: 0.6;
    }

    .btn-fav {
        position: absolute;
        top: 1rem;
        right: 1rem;
        background: rgba(255, 255, 255, 0.95);
        border: 2px solid var(--coffee-border);
        border-radius: 50%;
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        backdrop-filter: blur(15px);
        z-index: 5;
        box-shadow: 0 3px 15px rgba(139, 69, 19, 0.2);
    }

    .btn-fav:hover {
        background: rgba(255, 255, 255, 1);
        transform: scale(1.15);
        box-shadow: 0 6px 20px rgba(139, 69, 19, 0.3);
        border-color: var(--primary-brown);
    }

    .btn-fav i {
        font-size: 1.3rem;
        transition: all 0.3s ease;
    }

    .order-form {
        margin-top: auto;
        padding-top: 1.25rem;
        border-top: 2px solid var(--coffee-light);
    }

    .form-row {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.25rem;
    }

    .quantity-group {
        flex: 0 0 110px;
    }

    .notes-group {
        flex: 1;
    }

    .form-label {
        font-weight: 600;
        color: var(--text-primary);
        font-size: 0.85rem;
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-label::before {
        content: '';
        width: 3px;
        height: 15px;
        background: var(--coffee-gradient);
        border-radius: 2px;
    }

    .form-control {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
        background: #f8f9fa;
        font-size: 0.95rem;
        font-weight: 500;
    }

    .form-control:focus {
        border-color: var(--primary-brown);
        box-shadow: 0 0 0 3px var(--coffee-light);
        background: white;
        outline: none;
    }

    .form-control-sm {
        padding: 0.75rem 1rem;
        font-size: 0.95rem;
    }

    .btn-keranjang {
        background: var(--coffee-gradient);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 1rem 1.5rem;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: 1rem;
        box-shadow: 0 4px 15px rgba(139, 69, 19, 0.3);
    }

    .btn-keranjang:hover {
        background: linear-gradient(135deg, var(--dark-brown) 0%, var(--primary-brown) 100%);
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(139, 69, 19, 0.4);
        color: white;
    }

    .btn-keranjang:before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .btn-keranjang:hover:before {
        left: 100%;
    }

    .btn-keranjang::after {
        content: '🛒';
        margin-left: 0.5rem;
    }

    .alert-success {
        border: none;
        border-radius: var(--border-radius);
        padding: 1.25rem 1.75rem;
        margin-bottom: 2rem;
        background: var(--coffee-gradient);
        color: white;
        box-shadow: var(--shadow-soft);
        position: relative;
        overflow: hidden;
    }

    .alert-success::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
        background: rgba(255, 255, 255, 0.4);
    }

    .alert-success::after {
        content: '✓';
        position: absolute;
        right: 1.5rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1.5rem;
        font-weight: bold;
    }

    .container {
        max-width: 1400px;
        padding: 0 2rem;
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 2.5rem;
        padding: 1.5rem 0;
    }

    /* Tablet Responsiveness */
    @media (max-width: 992px) {
        .menu-grid {
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }

        .hero-title {
            font-size: 2.2rem;
        }

        .container {
            padding: 0 1.5rem;
        }
    }

    /* Mobile Tablet */
    @media (max-width: 768px) {
        .container {
            padding: 0 1rem;
        }

        .menu-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
            padding: 1rem 0;
        }

        .hero-title {
            font-size: 1.8rem;
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1rem;
            padding: 0 1rem;
        }

        .hero-section {
            padding: 2rem 0;
            margin-bottom: 1.5rem;
        }

        .card-body {
            padding: 1.25rem;
            gap: 0.75rem;
        }

        .card-title {
            font-size: 1.2rem;
            min-height: auto;
        }

        .card-text {
            font-size: 0.9rem;
            -webkit-line-clamp: 2;
            min-height: 3em;
        }

        .card-price {
            font-size: 1.3rem;
            padding: 0.6rem 0;
        }

        .form-row {
            flex-direction: column;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .quantity-group {
            flex: none;
        }

        .form-label {
            font-size: 0.8rem;
            margin-bottom: 0.4rem;
        }

        .form-control {
            padding: 0.6rem 0.8rem;
            font-size: 0.9rem;
        }

        .btn-keranjang {
            padding: 0.8rem 1rem;
            font-size: 0.85rem;
            margin-top: 0.75rem;
        }

        .btn-fav {
            width: 40px;
            height: 40px;
            top: 0.75rem;
            right: 0.75rem;
        }

        .btn-fav i {
            font-size: 1.1rem;
        }

        .card-img-container {
            height: 200px;
        }

        .order-form {
            padding-top: 1rem;
        }

        .alert-success {
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }
    }

    /* Mobile Phone */
    @media (max-width: 480px) {
        .container {
            padding: 0 0.75rem;
        }

        .menu-grid {
            gap: 1.25rem;
            padding: 0.75rem 0;
        }

        .hero-section {
            padding: 1.5rem 0;
            margin-bottom: 1rem;
        }

        .hero-title {
            font-size: 1.6rem;
            margin-bottom: 0.4rem;
        }

        .hero-subtitle {
            font-size: 0.9rem;
            padding: 0 0.5rem;
        }

        .card {
            margin: 0 0.25rem;
        }

        .card-body {
            padding: 1rem;
            gap: 0.6rem;
        }

        .card-title {
            font-size: 1.1rem;
            line-height: 1.3;
        }

        .card-text {
            font-size: 0.85rem;
            line-height: 1.4;
            -webkit-line-clamp: 2;
            min-height: 2.5em;
        }

        .card-price {
            font-size: 1.2rem;
            padding: 0.5rem 0;
        }

        .card-price::before {
            font-size: 1rem;
            left: 0.75rem;
        }

        .card-img-container {
            height: 180px;
        }

        .img-placeholder {
            font-size: 1rem;
            gap: 0.4rem;
        }

        .img-placeholder i {
            font-size: 1.5rem;
        }

        .form-row {
            gap: 0.6rem;
            margin-bottom: 0.8rem;
        }

        .form-label {
            font-size: 0.75rem;
            margin-bottom: 0.3rem;
        }

        .form-label::before {
            width: 2px;
            height: 12px;
        }

        .form-control {
            padding: 0.5rem 0.7rem;
            font-size: 0.85rem;
        }

        .btn-keranjang {
            padding: 0.7rem 1rem;
            font-size: 0.8rem;
            margin-top: 0.6rem;
            letter-spacing: 0.3px;
        }

        .btn-fav {
            width: 36px;
            height: 36px;
            top: 0.6rem;
            right: 0.6rem;
        }

        .btn-fav i {
            font-size: 1rem;
        }

        .order-form {
            padding-top: 0.8rem;
        }

        .alert-success {
            padding: 0.8rem 1rem;
            margin-bottom: 1rem;
            font-size: 0.85rem;
        }

        .alert-success::after {
            font-size: 1.2rem;
            right: 1rem;
        }
    }

    /* Very Small Phones */
    @media (max-width: 360px) {
        .container {
            padding: 0 0.5rem;
        }

        .hero-title {
            font-size: 1.4rem;
        }

        .hero-subtitle {
            font-size: 0.8rem;
        }

        .card-body {
            padding: 0.8rem;
        }

        .card-title {
            font-size: 1rem;
        }

        .card-text {
            font-size: 0.8rem;
        }

        .card-price {
            font-size: 1.1rem;
        }

        .card-img-container {
            height: 160px;
        }

        .form-control {
            padding: 0.4rem 0.6rem;
            font-size: 0.8rem;
        }

        .btn-keranjang {
            padding: 0.6rem 0.8rem;
            font-size: 0.75rem;
        }

        .menu-grid {
            gap: 1rem;
        }
    }

    /* Landscape Mobile */
    @media (max-width: 768px) and (orientation: landscape) {
        .hero-section {
            padding: 1rem 0;
        }

        .hero-title {
            font-size: 1.6rem;
        }

        .hero-subtitle {
            font-size: 0.9rem;
        }

        .card-img-container {
            height: 160px;
        }

        .menu-grid {
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.25rem;
        }
    }

    /* Utility classes */
    .mb-2 { margin-bottom: 0.5rem; }
    .mb-4 { margin-bottom: 1.5rem; }
    .mt-4 { margin-top: 1.5rem; }
    .mt-auto { margin-top: auto; }
    .w-100 { width: 100%; }
    .d-flex { display: flex; }
    .flex-column { flex-direction: column; }
    .h-100 { height: 100%; }
    .text-center { text-align: center; }
    .text-danger { color: var(--danger-color) !important; }
    .text-muted { color: var(--text-secondary) !important; }
    .fa-solid { font-weight: 900; }
    .fa-regular { font-weight: 400; }

    /* Coffee-themed animations */
    .menu-card {
        opacity: 0;
        transform: translateY(30px);
        animation: coffeeRise 0.8s ease forwards;
    }

    .menu-card:nth-child(1) { animation-delay: 0.1s; }
    .menu-card:nth-child(2) { animation-delay: 0.2s; }
    .menu-card:nth-child(3) { animation-delay: 0.3s; }
    .menu-card:nth-child(4) { animation-delay: 0.4s; }
    .menu-card:nth-child(5) { animation-delay: 0.5s; }
    .menu-card:nth-child(6) { animation-delay: 0.6s; }

    @keyframes coffeeRise {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Coffee steam animation for hover */
    .card:hover::before {
        content: '';
        position: absolute;
        top: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 20px;
        height: 20px;
        background: radial-gradient(circle, rgba(255,255,255,0.6) 0%, transparent 70%);
        border-radius: 50%;
        animation: steam 2s ease-in-out infinite;
        z-index: 10;
    }

    @keyframes steam {
        0%, 100% { opacity: 0; transform: translateX(-50%) translateY(0px) scale(1); }
        50% { opacity: 1; transform: translateX(-50%) translateY(-15px) scale(1.5); }
    }

    /* Loading animation dengan tema coffee */
    .loading-coffee {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 3px solid var(--coffee-light);
        border-radius: 50%;
        border-top-color: var(--primary-brown);
        animation: spin 1s ease-in-out infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    /* Touch-friendly improvements for mobile */
    @media (max-width: 768px) {
        .btn-fav {
            min-width: 44px;
            min-height: 44px;
            touch-action: manipulation;
        }

        .form-control {
            min-height: 44px;
            touch-action: manipulation;
        }

        .btn-keranjang {
            min-height: 48px;
            touch-action: manipulation;
            -webkit-tap-highlight-color: transparent;
        }

        .btn-keranjang:active {
            transform: translateY(-1px);
        }
    }

    /* Prevent zoom on input focus (iOS Safari) */
    @media (max-width: 768px) {
        .form-control {
            font-size: 16px;
        }
    }

    /* Fix for iOS Safari bottom padding */
    @media (max-width: 768px) {
        .container {
            padding-bottom: env(safe-area-inset-bottom, 0);
        }
    }

    /* Smooth scrolling for mobile */
    @media (max-width: 768px) {
        html {
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
        }
    }
</style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="{{ route('pembeli.dashboard.index') }}">
                @if(file_exists(public_path('images/logo.jpg')))
                    <img src="{{ asset('images/logo.jpg') }}" alt="BUNA COFFEE Logo" class="logo-img">
                @else
                    <span class="coffee-icon">☕</span>
                @endif
                BUNA COFFEE
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link-custom" href="{{ route('pembeli.dashboard.index') }}">
                            <i class="fas fa-home me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-custom" href="{{ route('pembeli.menu.index') }}">
                            <i class="fas fa-coffee me-1"></i> Menu
                        </a>
                    </li>
                    <li class="nav-item position-relative">
                        <a class="nav-link-custom" href="{{ route('pembeli.keranjang.index') }}" id="cartLink">
                            <i class="fas fa-shopping-cart me-1"></i> Keranjang
                            <span class="cart-badge" id="cartBadge" style="display: none;">0</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-custom" href="{{ route('pembeli.pesanan.riwayat') }}">
                            <i class="fas fa-history me-1"></i> Riwayat
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-custom" href="{{ route('pembeli.favorit.index') }}">
                            <i class="fas fa-heart me-1"></i> Favorit
                        </a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ url('/logout') }}" style="display: inline">
                            @csrf
                            <button type="submit" class="nav-link-custom logout-btn" onclick="return confirm('Apakah Anda yakin ingin logout?')">
                                <i class="fas fa-sign-out-alt me-1"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container  main-content">
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('warning'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                {{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('info'))
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <i class="fas fa-info-circle me-2"></i>
                {{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Breadcrumb (optional) -->
        @if(isset($breadcrumbs))
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-custom">
                    @foreach($breadcrumbs as $breadcrumb)
                        @if($loop->last)
                            <li class="breadcrumb-item active">{{ $breadcrumb['title'] }}</li>
                        @else
                            <li class="breadcrumb-item">
                                <a href="{{ $breadcrumb['url'] }}">{{ $breadcrumb['title'] }}</a>
                            </li>
                        @endif
                    @endforeach
                </ol>
            </nav>
        @endif

        <!-- Welcome Banner -->
        <div class="mt-4 welcome-banner">
            <div class="welcome-text">
                <h2><i class="fas fa-coffee me-2"></i>Selamat Datang di BUNA COFFEE</h2>
                <p>Nikmati pengalaman coffee shop terbaik dengan menu pilihan berkualitas premium</p>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <a href="{{ route('pembeli.menu.index') }}" class="action-card">
                <i class="fas fa-coffee action-icon"></i>
                <h5 class="action-title">Jelajahi Menu</h5>
                <p class="action-desc">Temukan berbagai pilihan kopi dan makanan lezat</p>
            </a>

            <a href="{{ route('pembeli.keranjang.index') }}" class="action-card">
                <i class="fas fa-shopping-cart action-icon"></i>
                <h5 class="action-title">Keranjang Saya</h5>
                <p class="action-desc">Lihat dan kelola pesanan Anda</p>
            </a>

            <a href="{{ route('pembeli.pesanan.riwayat') }}" class="action-card">
                <i class="fas fa-history action-icon"></i>
                <h5 class="action-title">Riwayat Pesanan</h5>
                <p class="action-desc">Lacak status dan histori pemesanan</p>
            </a>

            <a href="{{ route('pembeli.favorit.index') }}" class="action-card">
                <i class="fas fa-heart action-icon"></i>
                <h5 class="action-title">Menu Favorit</h5>
                <p class="action-desc">Akses cepat ke menu kesukaan Anda</p>
            </a>
        </div>

        <!-- Content Area -->
        <div class="row">
            <div class="col-12">
                @hasSection('welcome_banner')
                    @yield('welcome_banner')
                @endif

                <div class="card-modern">
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <div class="container mt-4">
                            <div class="menu-grid">
                                @foreach ($menus as $menu)
                                <div class="menu-card">
                                    <div class="card h-100">
                                        <div class="card-img-container">
                                            @if ($menu->gambar && file_exists(storage_path('app/public/' . $menu->gambar)))
                                                <img src="{{ asset('storage/' . $menu->gambar) }}"
                                                    class="img-fixed"
                                                    alt="{{ $menu->nama_menu }}"
                                                    loading="lazy">
                                            @else
                                                <div class="img-placeholder">
                                                    <i class="fas fa-coffee"></i>
                                                    <span>{{ $menu->nama_menu }}</span>
                                                </div>
                                            @endif

                                            {{-- Tombol favorit --}}
                                            <button class="btn-fav" data-menu-id="{{ $menu->id }}">
                                                @php
                                                    $isFavorit = $menu->favorit()->where('user_id', auth()->id())->exists();
                                                @endphp
                                                <i class="{{ $isFavorit ? 'fa-solid text-danger' : 'fa-regular text-muted' }} fa-heart"></i>
                                            </button>
                                        </div>

                                        <div class="card-body d-flex flex-column">
                                            <h5 class="card-title">{{ $menu->nama_menu }}</h5>
                                            <p class="card-text">{{ $menu->deskripsi }}</p>
                                            <div class="card-price">Rp{{ number_format($menu->harga) }}</div>

                                            <form action="{{ route('pembeli.keranjang.tambah') }}" method="POST" class="order-form">
                                                @csrf
                                                <input type="hidden" name="id_menu" value="{{ $menu->id }}">

                                                <div class="form-row">
                                                    <div class="quantity-group">
                                                        <label for="jumlah-{{ $menu->id }}" class="form-label">
                                                            <i class="fas fa-sort-numeric-up"></i>
                                                            Jumlah
                                                        </label>
                                                        <input type="number" name="jumlah" id="jumlah-{{ $menu->id }}" value="1" min="1" class="form-control form-control-sm" required>
                                                    </div>
                                                    <div class="notes-group">
                                                        <label for="catatan-{{ $menu->id }}" class="form-label">
                                                            <i class="fas fa-sticky-note"></i>
                                                            Catatan
                                                        </label>
                                                        <input type="text" name="catatan" id="catatan-{{ $menu->id }}" class="form-control form-control-sm" placeholder="Tambahkan catatan khusus...">
                                                    </div>
                                                </div>

                                                <button type="submit" class="btn btn-keranjang btn-sm w-100">Tambah ke Keranjang</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer-custom">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-md-start text-center">
                    <p class="mb-0">&copy; {{ date('Y') }} BUNA COFFEE. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end text-center">
                    <p class="mb-0">Crafted with <i class="fas fa-heart text-danger"></i> for coffee lovers</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Toast Container -->
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1055;">
        <div id="liveToast" class="toast toast-custom" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header bg-transparent border-0 text-white">
                <i class="fas fa-coffee me-2"></i>
                <strong class="me-auto">BUNA COFFEE</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body" id="toastMessage">
                <!-- Toast message will be inserted here -->
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="d-none" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; display: flex; align-items: center; justify-content: center;">
        <div class="text-center text-white">
            <div class="loading mb-3"></div>
            <p>Loading...</p>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){

    // Ambil CSRF token dari meta tag
    const csrfToken = $('meta[name="csrf-token"]').attr('content');

    /* ==========================
       1. Toggle Favorit
    ========================== */
    $(document).on('click', '.btn-fav', function(e) {
        e.preventDefault();
        let btn = $(this);
        let menuId = btn.data('menu-id');

        $.ajax({
            url: "{{ route('pembeli.favorit.toggle') }}", // pastikan route ini sesuai dengan route toggle()
            type: 'POST',
            data: {
                _token: csrfToken,
                menu_id: menuId
            },
            beforeSend: function(){
                btn.prop('disabled', true);
            },
            success: function(response){
                if(response.status === 'added'){
                    btn.find('i').removeClass('fa-regular text-muted')
                                 .addClass('fa-solid text-danger');
                    showToast('Menu ditambahkan ke favorit ❤️');
                } else {
                    btn.find('i').removeClass('fa-solid text-danger')
                                 .addClass('fa-regular text-muted');
                    showToast('Menu dihapus dari favorit 💔');
                }
            },
            error: function(){
                showToast('Terjadi kesalahan. Coba lagi.');
            },
            complete: function(){
                btn.prop('disabled', false);
            }
        });
    });

    /* ==========================
       2. Tambah ke Keranjang (AJAX)
    ========================== */
    $(document).on('submit', '.order-form', function(e){
        e.preventDefault();
        let form = $(this);

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            beforeSend: function(){
                $('#loadingOverlay').removeClass('d-none');
            },
            success: function(response){
                showToast('Menu berhasil ditambahkan ke keranjang 🛒');
                form.trigger('reset'); // reset form setelah submit
            },
            error: function(xhr){
                if(xhr.status === 422){
                    let errors = xhr.responseJSON.errors;
                    let msg = Object.values(errors).map(err => err.join('<br>')).join('<br>');
                    showToast(msg);
                } else {
                    showToast('Terjadi kesalahan saat menambahkan ke keranjang.');
                }
            },
            complete: function(){
                $('#loadingOverlay').addClass('d-none');
            }
        });
    });

    /* ==========================
       3. Fungsi Toast
    ========================== */
    function showToast(message){
        $('#toastMessage').html(message);
        let toastEl = new bootstrap.Toast($('#liveToast'));
        toastEl.show();
    }

});
</script>

</body>
</html>
