<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $t['title']; ?></title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@600;800&family=Montserrat:wght@400;600&display=swap');
        .footer-title {
            font-family: 'Orbitron', sans-serif;
            font-size: 22px;
            letter-spacing: 1px;
        }
        .footer-text {
            font-family: 'Montserrat', sans-serif;
            font-size: 16px;
        }
        html { scroll-behavior: smooth; }
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: #f0f9ff;
        }
        .hero-title { font-family: 'Playfair Display', serif; }
        
        .hero {
            background-size: cover;
            background-position: center;
            transition: background-image 1.8s ease-in-out;
            position: relative;
            z-index: 0;
        }
        .service-card {
            position: relative;
            z-index: 10;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .service-card:hover {
            transform: translateY(-15px) scale(1.03);
            box-shadow: 0 25px 50px -12px rgb(0 0 0 / 0.25);
        }
        .project:hover img {
            transform: scale(1.15);
        }
        .lang-btn { transition: all 0.3s; opacity: 0.6; }
        .lang-btn.active { opacity: 1; font-weight: bold; border-bottom: 2px solid white; }
        
        .stat-number {
            font-family: 'Orbitron', sans-serif;
            font-size: 56px;
            font-weight: 800;
            letter-spacing: 2px;
            color: #ffffff;
            text-shadow:
                0 0 10px #00b4db,
                0 0 20px #00b4db,
                0 0 40px #0077b6;
            transition: 0.2s;
        }
        .stat-text {
            margin-top: 10px;
            font-size: 16px;
            opacity: 0.85;
        }
    </style>
</head>
<body class="bg-[#f0f9ff] overflow-x-hidden">