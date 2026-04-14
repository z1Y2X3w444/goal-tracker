@extends('layouts.app')

@section('content')

<style>
    .profile-container {
        padding: 30px;
    }

    .profile-wrapper {
        display: flex;
        gap: 25px;
    }

    /* LEFT CARD */
    .profile-card {
        width: 300px;
        background: white;
        border-radius: 20px;
        padding: 30px 20px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }

    .avatar {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 15px;
        border: 4px solid #3B82F6;
    }

    .name {
        font-size: 20px;
        font-weight: 600;
    }

    .email {
        font-size: 14px;
        color: #777;
        margin-bottom: 20px;
    }

    .btn-edit {
        display: inline-block;
        padding: 10px 20px;
        background: linear-gradient(135deg, #3B82F6, #2563EB);
        color: white;
        border-radius: 10px;
        text-decoration: none;
        font-size: 14px;
    }

    /* RIGHT SIDE */
    .right {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }

    /* STATS */
    .stats {
        display: flex;
        gap: 20px;
    }

    .stat {
        flex: 1;
        padding: 20px;
        border-radius: 15px;
        color: white;
    }

    .blue { background: linear-gradient(135deg, #3B82F6, #2563EB); }
    .green { background: linear-gradient(135deg, #10B981, #059669); }
    .purple { background: linear-gradient(135deg, #8B5CF6, #7C3AED); }

    .stat h3 {
        font-size: 14px;
        margin-bottom: 8px;
    }

    .stat h1 {
        font-size: 26px;
    }

    /* ABOUT */
    .about p {
        color: #555;
        line-height: 1.6;
    }

</style>

<div class="profile-container">

    <div class="profile-wrapper">

        <!-- LEFT -->
        <div class="profile-card">
            <img src="{{ asset('images/' . $user->photo) }}" class="avatar">

            <div class="name">{{ $user->name }}</div>
            <div class="email">{{ $user->email }}</div>

            <a href="/profile/edit" class="btn-edit">Edit Profile</a>
        </div>

        <!-- RIGHT -->
        <div class="right">

            <!-- STATS -->
            <div class="stats">

                <div class="stat blue">
                    <h3>Total Goals</h3>
                    <h1>{{ $goals->count() }}</h1>
                </div>

                <div class="stat green">
                    <h3>Selesai</h3>
                    <h1>{{ $goals->where('progress',100)->count() }}</h1>
                </div>

                <div class="stat purple">
                    <h3>Rata-rata</h3>
                    <h1>{{ $goals->count() ? round($goals->avg('progress')) : 0 }}%</h1>
                </div>

            </div>

            <!-- ABOUT -->
            <div class="card about">
                <h3>📌 Tentang Saya</h3>
                <p>
                    Ini adalah Website Goal Tracker 😎  
                    Untuk mengatur target, pantau progress, dan jadi lebih produktif tiap hari 🚀
                </p>
            </div>

        </div>

    </div>

</div>

@endsection