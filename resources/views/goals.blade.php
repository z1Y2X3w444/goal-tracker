@extends('layouts.app')

@section('content')

    <title>Goals</title>
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            display: flex;
            background: #F3F4F6;
        }

        /* SIDEBAR */
        .sidebar {
            width: 240px;
            background: #1E3A8A;
            color: white;
            height: 100vh;
            padding: 25px;
        }

        .sidebar h2 {
            margin-bottom: 30px;
        }

        .sidebar p {
            margin: 15px 0;
            padding: 10px;
            border-radius: 8px;
            cursor: pointer;
        }

        .sidebar p:hover {
            background: rgba(255,255,255,0.2);
        }

        .active {
            background: rgba(255,255,255,0.3);
        }

        /* MAIN */
        .main {
            flex: 1;
        }

        .header {
            background: #E5E7EB;
            padding: 20px;
            font-size: 20px;
            font-weight: 600;
            color: #1E3A8A;
        }

        .content {
            padding: 30px;
        }

        /* BUTTON */
        .btn-add {
            background: #3B82F6;
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
        }

        /* CARD GOALS */
        .goal-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-top: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .goal-top {
            display: flex;
            justify-content: space-between;
        }

        .goal-title {
            font-weight: 600;
            font-size: 18px;
        }

        .progress-bar {
            width: 100%;
            background: #E5E7EB;
            height: 10px;
            border-radius: 10px;
            margin-top: 10px;
        }

        .progress-fill {
            height: 100%;
            border-radius: 10px;
            background: #10B981;
        }

        .actions {
            margin-top: 10px;
        }

        .actions a {
            margin-right: 10px;
            text-decoration: none;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 12px;
            color: white;
        }

        .edit { background: #3B82F6; }
        .delete { background: #EF4444; }

    </style>
</head>
<body>


<!-- MAIN -->
<div class="main">

    <div class="header">
        Daftar Goals
    </div>

    <div class="content">

        <a href="/goal/create" class="btn-add">+ Tambah Goal</a>

        @foreach($goals as $g)
        <div class="goal-card">

            <div class="goal-top">
                <div class="goal-title">{{ $g->nama }}</div>
                <div>{{ $g->progress }}%</div>
            </div>

            <p>Target: {{ $g->target }}</p>
            <p>Deadline: {{ $g->deadline }}</p>

            <!-- PROGRESS BAR -->
            <div class="progress-bar">
                <div class="progress-fill" style="width: {{ $g->progress }}%;"></div>
            </div>

            <!-- ACTION -->
            <div class="actions">
                <a href="/goal/edit/{{ $g->id }}" class="edit">Edit</a>
                <a href="/goal/delete/{{ $g->id }}" class="delete">Delete</a>
            </div>

        </div>
        @endforeach

    </div>

</div>


@endsection