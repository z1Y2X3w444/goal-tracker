<!DOCTYPE html>
<html>
<head>
    <title>Goal Tracker</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
      @yield('style')
    <style>
        body {
            margin: 0;
            font-family: Poppins;
            display: flex;
            background: #F3F4F6;
        }

  .sidebar {
    width: 240px;
    background: #1E3A8A;
    color: white;
    height: 100vh;
    padding: 25px;
}

.sidebar a {
    text-decoration: none;
    color: white; 
}

.sidebar p {
    margin: 15px 0;
    padding: 10px;
    border-radius: 8px;
    color: white; /* 🔥 TAMBAHIN INI */
}

.sidebar p:hover {
    background: rgba(255,255,255,0.2);
}
.sidebar h2 {
    color: white;
    margin-bottom: 30px;
    font-size: 20px;
}

        .main {
            flex: 1;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>🎯 Goal Tracker</h2>

    <a href="/dashboard"><p>🏠 Dashboard</p></a>
    <a href="/goals"><p>🎯 Goals</p></a>
    <a href="/info"><p>📊 Info</p></a>
    <a href="/progress"><p>📈 Progress</p></a>
    <a href="/profile"><p>👤 Profile</p></a>
    <a href="/logout"><p>🚪 Logout</p></a>
</div>

<div class="main">
    @yield('content')
</div>

</body>
</html>