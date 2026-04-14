<!DOCTYPE html>
<html>
<head>
    <title>Goal Tracker</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            height: 100vh;
            overflow: hidden;
        }

        /* BACKGROUND */
        .hero {
            height: 100vh;
            background: 
                linear-gradient(rgba(30,58,138,0.75), rgba(30,58,138,0.85)),
                url('{{ asset('images/bg.jpg') }}');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
        }

        /* NAVBAR */
        .navbar {
            display: flex;
            justify-content: space-between;
            padding: 20px 50px;
            color: white;
        }

        .logo {
            font-weight: 700;
            font-size: 20px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            padding: 6px 12px;
            border-radius: 6px;
            transition: 0.3s;
        }

        .nav-links a:hover {
            background: rgba(255,255,255,0.2);
        }

        /* HERO CONTENT */
        .content {
            flex: 1;
            display: flex;
            align-items: center;
            padding: 0 80px;
        }

        .text-box {
            max-width: 500px;
            color: white;
        }

        .text-box h1 {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .text-box p {
            font-size: 16px;
            opacity: 0.9;
            margin-bottom: 25px;
        }

        .btn {
            display: inline-block;
            padding: 12px 25px;
            background: #3B82F6;
            color: white;
            border-radius: 10px;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn:hover {
            background: #2563EB;
            transform: translateY(-2px);
        }

        /* GLASS EFFECT CARD */
        .glass {
            position: absolute;
            right: 80px;
            bottom: 80px;
            width: 300px;
            padding: 20px;
            border-radius: 20px;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            color: white;
        }

        .glass h3 {
            margin-bottom: 10px;
        }

        .glass p {
            font-size: 14px;
            opacity: 0.8;
        }

    </style>
</head>

<body>

<div class="hero">

    <!-- NAVBAR -->
    <div class="navbar">
        <div class="logo">🎯 Goal Tracker</div>

        <div class="nav-links">
            <a href="/login" class="btn">Login</a>
             <a href="/register" class="btn">Register</a>
           
        </div>
    </div>

    <!-- CONTENT -->
    <div class="content">
        <div class="text-box">
            <h1>Coba Capai Targetmu 🚀</h1>
            <p>
                Atur goal, pantau progress, dan jadi lebih produktif setiap hari.
            </p>

           <a href="/login" class="btn">Login Sekarang</a>
           <a href="/register" class="btn">Regist sekarang</a>
        </div>
    </div>

    <!-- FLOATING GLASS CARD -->
    <div class="glass">
        <h3>🔥 Kenapa pakai ini?</h3>
        <p>
            Simple, cepat, dan bantu kamu konsisten mencapai target harian.
        </p>
    </div>

</div>

</body>
</html>