@extends('layouts.app')

@section('content')

<style>
    .progress-container {
        padding: 30px;
    }

    .title {
        font-size: 26px;
        font-weight: 600;
        color: #1E3A8A;
        margin-bottom: 25px;
    }

    /* CARD SUMMARY */
    .cards {
        display: flex;
        gap: 20px;
        margin-bottom: 30px;
    }

    .card {
        flex: 1;
        padding: 20px;
        border-radius: 15px;
        color: white;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    .blue { background: linear-gradient(135deg, #3B82F6, #2563EB); }
    .green { background: linear-gradient(135deg, #10B981, #059669); }
    .purple { background: linear-gradient(135deg, #8B5CF6, #7C3AED); }

    .card h3 {
        font-size: 14px;
        margin-bottom: 10px;
        opacity: 0.9;
    }

    .card h1 {
        font-size: 28px;
    }

    /* LIST */
    .list {
        background: white;
        padding: 20px;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    }

    .item {
        margin-bottom: 20px;
    }

    .item:last-child {
        margin-bottom: 0;
    }

    .item-top {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
    }

    .bar {
        width: 100%;
        height: 10px;
        background: #E5E7EB;
        border-radius: 10px;
        overflow: hidden;
    }

    .fill {
        height: 100%;
        border-radius: 10px;
    }

    .low { background: #EF4444; }
    .medium { background: #F59E0B; }
    .high { background: #10B981; }

</style>

<div class="progress-container">

    <div class="title">📈 Progress Goals</div>

    <!-- SUMMARY -->
    <div class="cards">
        <div class="card blue">
            <h3>Total Goals</h3>
            <h1>{{ $goals->count() }}</h1>
        </div>

        <div class="card green">
            <h3>Rata-rata Progress</h3>
            <h1>
                {{ $goals->count() ? round($goals->avg('progress')) : 0 }}%
            </h1>
        </div>

        <div class="card purple">
            <h3>Paling Tinggi</h3>
            <h1>
                {{ $goals->max('progress') ?? 0 }}%
            </h1>
        </div>
    </div>

    <!-- LIST -->
    <div class="list">
        <h3 style="margin-bottom:15px;">📋 Detail Progress</h3>

        @forelse($goals as $g)
        <div class="item">

            <div class="item-top">
                <div>
                    <b>{{ $g->nama }}</b><br>
                    <small>Target: {{ $g->target }}</small>
                </div>

                <div>
                    <b>{{ $g->progress }}%</b>
                </div>
            </div>

            <div class="bar">
                <div class="fill 
                    @if($g->progress >= 75) high
                    @elseif($g->progress >= 40) medium
                    @else low
                    @endif
                " style="width: {{ $g->progress }}%"></div>
            </div>

        </div>
        @empty
        <p style="text-align:center; color:#888;">Belum ada progress 😢</p>
        @endforelse

    </div>

</div>

@endsection