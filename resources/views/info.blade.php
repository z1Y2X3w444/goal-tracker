@extends('layouts.app')

@section('content')

<style>
    .info-container {
        padding: 30px;
    }

    .info-title {
        font-size: 26px;
        font-weight: 600;
        margin-bottom: 25px;
        color: #1E3A8A;
    }

    .info-cards {
        display: flex;
        gap: 20px;
        margin-bottom: 30px;
    }

    .info-card {
        flex: 1;
        padding: 20px;
        border-radius: 15px;
        color: white;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    .card-blue { background: linear-gradient(135deg, #3B82F6, #2563EB); }
    .card-green { background: linear-gradient(135deg, #10B981, #059669); }
    .card-purple { background: linear-gradient(135deg, #8B5CF6, #7C3AED); }

    .info-card h3 {
        font-size: 14px;
        margin-bottom: 10px;
        opacity: 0.9;
    }

    .info-card h1 {
        font-size: 28px;
    }

    /* LIST GOALS */
    .goal-list {
        background: white;
        padding: 20px;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    }

    .goal-item {
        display: flex;
        justify-content: space-between;
        padding: 15px;
        border-bottom: 1px solid #eee;
    }

    .goal-item:last-child {
        border-bottom: none;
    }

    .progress-bar {
        width: 100px;
        height: 8px;
        background: #eee;
        border-radius: 10px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: #3B82F6;
    }

    .status {
        font-size: 12px;
        padding: 5px 10px;
        border-radius: 999px;
    }

    .done { background: #D1FAE5; color: #065F46; }
    .process { background: #FEF3C7; color: #92400E; }
    .low { background: #FEE2E2; color: #991B1B; }

</style>

<div class="info-container">

    <div class="info-title">📊 Info & Statistik Goals</div>

    <!-- CARDS -->
    <div class="info-cards">
        <div class="info-card card-blue">
            <h3>Total Goals</h3>
            <h1>{{ $goals->count() }}</h1>
        </div>

        <div class="info-card card-green">
            <h3>Goals Selesai</h3>
            <h1>{{ $goals->where('progress', 100)->count() }}</h1>
        </div>

        <div class="info-card card-purple">
            <h3>Masih Progress</h3>
            <h1>{{ $goals->where('progress','<',100)->count() }}</h1>
        </div>
    </div>

    <!-- LIST GOALS -->
    <div class="goal-list">
        <h3 style="margin-bottom: 15px;">📋 Detail Goals</h3>

        @forelse($goals as $g)
        <div class="goal-item">
            <div>
                <b>{{ $g->nama }}</b><br>
                <small>Deadline: {{ $g->deadline }}</small>
            </div>

            <div style="text-align:right;">
                <div class="progress-bar">
                    <div class="progress-fill" style="width: {{ $g->progress }}%"></div>
                </div>
                <br>

                <span class="status
                    @if($g->progress == 100) done
                    @elseif($g->progress >= 50) process
                    @else low
                    @endif
                ">
                    {{ $g->progress }}%
                </span>
            </div>
        </div>
        @empty
        <p style="text-align:center; color:#888;">Belum ada goal 😢</p>
        @endforelse

    </div>

</div>

@endsection