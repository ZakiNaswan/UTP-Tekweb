<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maroon Action Figure - UTP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        html { scroll-behavior: smooth; }
        
        /* Layout Fix: Latar belakang putih polos (Grid dihapus) */
        body {
            display: flex;
            flex-direction: column;
            min-vh-100;
            background-color: #ffffff;
            color: #212529;
        }
        main { flex: 1; }

        #katalog { scroll-margin-top: 20px; }

        /* Identitas Visual Maroon */
        .text-maroon { color: #800000 !important; }
        .bg-maroon { background-color: #800000 !important; }
        
        /* Kelas baru untuk pembatas antar seksi/halaman */
        .border-maroon { border-color: #800000 !important; }

        .btn-maroon { 
            background-color: #800000; 
            color: white; 
            border: none; 
            transition: 0.3s;
        }
        .btn-maroon:hover { 
            background-color: #a00000; 
            color: white; 
            transform: translateY(-2px);
        }
        
        .img-drop-shadow { filter: drop-shadow(0 15px 30px rgba(128, 0, 0, 0.2)); }

        .navbar-custom {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 2px solid #800000; /* Pembatas navbar warna maroon */
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-light navbar-custom sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-maroon" href="index.php">
                <i class="bi bi-robot me-2"></i>MaroonFigure.
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="index.php#katalog"><i class="bi bi-shop me-1"></i> Katalog Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="tentang.php"><i class="bi bi-info-circle me-1"></i> Tentang Kami</a>
                    </li>
                </ul>
                <div class="d-flex">
                    <a href="dashboard.php" class="btn btn-outline-danger btn-sm rounded-pill px-4 fw-bold">
                        <i class="bi bi-gear-fill me-1"></i> Admin Panel
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">