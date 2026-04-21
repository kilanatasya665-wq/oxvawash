<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>OxvaWash Premium Laundry</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            /* Palet Warna Elegan: Deep Onyx & Champagne Gold */
            --primary-dark:  #1a1a1a; /* Hitam elegan */
            --accent-gold:   #c5a059; /* Emas premium */
            --accent-soft:   #e2d1b0; /* Emas muda */
            --bg-gradient:   #f8f7f5; /* Putih tulang hangat */
            --text-muted:    #6c757d;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            /* Latar belakang lebih bersih dan hangat */
            background: radial-gradient(circle at center, #ffffff 0%, #f1efeb 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px;
            position: relative;
            overflow: hidden;
        }

        /* Bubbles - Diubah menjadi kilauan lembut (soft glows) */
        .bubble {
            position: fixed;
            border-radius: 50%;
            background: rgba(197, 160, 89, 0.08);
            border: 1px solid rgba(197, 160, 89, 0.1);
            animation: float 8s ease-in-out infinite;
            pointer-events: none;
        }
        .bubble:nth-child(1) { width: 120px; height: 120px; top: 5%; left: -2%;   animation-delay: 0s; }
        .bubble:nth-child(2) { width: 60px;  height: 60px;  top: 65%; left: 10%;  animation-delay: 1s; }
        .bubble:nth-child(3) { width: 80px;  height: 80px;  top: 15%; right: 2%;  animation-delay: 0.5s; }
        .bubble:nth-child(4) { width: 40px;  height: 40px;  top: 80%; right: 12%; animation-delay: 2s; }
        .bubble:nth-child(5) { width: 70px;  height: 70px;  bottom: 5%; left: 20%; animation-delay: 3s; }

        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); opacity: 0.5; }
            50%      { transform: translateY(-20px) scale(1.05); opacity: 0.8; }
        }

        /* Card */
        .card-wrap {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(197, 160, 89, 0.2);
            border-radius: 32px;
            padding: 50px 40px;
            width: 100%;
            max-width: 400px;
            text-align: center;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 2;
        }

        /* Logo */
        .logo-ring-wrap {
            position: relative;
            width: 110px;
            height: 110px;
            margin: 0 auto 25px;
        }

        .logo-ring {
            position: absolute;
            inset: 0;
            border-radius: 50%;
            border: 1px solid var(--accent-soft);
            border-top: 1px solid var(--accent-gold);
            animation: spin 15s linear infinite;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }

        .logo-ring-wrap img {
            position: relative;
            z-index: 1;
            width: 100%;
            height: 100%;
            object-fit: contain;
            /* Filter ini opsional, untuk memberikan kesan premium jika logo punya warna gelap */
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.05));
        }

        /* Brand name */
        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--primary-dark);
            margin-bottom: 2px;
            letter-spacing: -0.5px;
        }
        .brand-name span { color: var(--accent-gold); }

        .brand-tagline {
            font-size: 0.75rem;
            color: var(--accent-gold);
            letter-spacing: 4px;
            text-transform: uppercase;
            margin-bottom: 35px;
            font-weight: 500;
        }

        /* Divider */
        .divider {
            height: 1px;
            background: linear-gradient(to right, transparent, var(--accent-soft), transparent);
            margin-bottom: 35px;
        }

        /* Buttons */
        .btn-solid {
            display: block;
            width: 100%;
            background: var(--primary-dark);
            color: #ffffff;
            border: none;
            border-radius: 12px; /* Lebih kotak sedikit untuk kesan tegas/luxury */
            padding: 16px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
            transition: all .3s ease;
            margin-bottom: 14px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .btn-solid:hover {
            background: #333333;
            color: var(--accent-soft);
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }

        .btn-ghost {
            display: block;
            width: 100%;
            background: transparent;
            color: var(--primary-dark);
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            padding: 15px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
            transition: all .3s ease;
        }
        .btn-ghost:hover {
            background: #fcfcfc;
            border-color: var(--accent-gold);
            color: var(--accent-gold);
        }

        .footer-text {
            margin-top: 30px;
            font-size: 0.7rem;
            color: var(--text-muted);
            letter-spacing: 0.5px;
        }
    </style>
</head>

<body>

    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    

    <div class="card-wrap">

        <div class="logo-ring-wrap">
            <div class="logo-ring"></div>
            <img src="{{ asset('vendor/adminlte/dist/img/logo.png') }}" alt="OxvaWash Logo">
        </div>

        <div class="brand-name">Oxva<span>Wash</span></div>
        <div class="brand-tagline">Premium Laundry</div>

        <div class="divider"></div>

        <a href="{{ route('register') }}" class="btn-solid">MULAI DAFTAR</a>
        <a href="{{ route('login') }}" class="btn-ghost">Masuk ke Akun</a>

        <p class="footer-text">EST. 2026 — OXVAWASH PREMIUM</p>

    </div>

</body>
</html>