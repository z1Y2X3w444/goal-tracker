@extends('layouts.app')

@section('content')

<style>
    .header {
        background: #E5E7EB;
        padding: 15px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .header h2 {
        color: #1E3A8A;
    }

    .search {
        width: 200px;
        padding: 8px 15px;
        border-radius: 20px;
        border: none;
        outline: none;
    }

    .content {
        padding: 30px;
    }

    .cards {
        display: flex;
        gap: 20px;
        margin-bottom: 20px;
    }

    .card {
        flex: 1;
        padding: 20px;
        border-radius: 12px;
        color: white;
    }

    .blue { background: linear-gradient(135deg, #3B82F6, #2563EB); }
    .green { background: linear-gradient(135deg, #10B981, #059669); }
    .purple { background: linear-gradient(135deg, #8B5CF6, #7C3AED); }

    .btn-add {
        background: #3B82F6;
        color: white;
        padding: 10px 15px;
        border-radius: 8px;
        text-decoration: none;
    }

    .table-box {
        background: #E5E7EB;
        padding: 10px;
        border-radius: 10px;
    }

    .row {
        display: flex;
        background: white;
        margin: 10px 0;
        padding: 15px;
        border-radius: 10px;
        justify-content: space-between;
        align-items: center;
    }

    .cell {
        width: 20%;
    }

    .actions a {
        margin-right: 10px;
        padding: 6px 12px;
        border-radius: 6px;
        color: white;
        text-decoration: none;
        font-size: 12px;
    }

    .edit { background: #3B82F6; }
    .delete { background: #EF4444; }

    .progress-pill {
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }

    .done { background: #D1FAE5; color: #065F46; }
    .medium { background: #FEF3C7; color: #92400E; }
    .low { background: #FEE2E2; color: #991B1B; }
</style>

<div class="header">
    <h2>Dashboard</h2>
    <input type="text" class="search" placeholder="Search...">
</div>

<div class="content">

    <div class="cards">
        <div class="card blue">
            <p>Total Goals</p>
            <h2>{{ $goals->count() }}</h2>
        </div>

        <div class="card green">
            <p>Goals Completed</p>
            <h2>{{ $goals->where('progress', 100)->count() }}</h2>
        </div>

        <div class="card purple">
            <p>Goals In Progress</p>
            <h2>{{ $goals->where('progress','<',100)->count() }}</h2>
        </div>
    </div>

    <div style="text-align:right; margin-bottom:15px;">
        <a href="/goal/create" class="btn-add">+ Tambah Goal</a>
    </div>

    <div class="table-box">

        <div class="row" style="font-weight:bold; background:transparent;">
            <div class="cell">Nama</div>
            <div class="cell">Target</div>
            <div class="cell">Deadline</div>
            <div class="cell">Progress</div>
            <div class="cell">Action</div>
        </div>

        @foreach($goals as $g)
        <div class="row">
            <div class="cell">{{ $g->nama }}</div>
            <div class="cell">{{ $g->target }}</div>
            <div class="cell">{{ $g->deadline }}</div>

            <div class="cell">
                <span class="progress-pill 
                    @if($g->progress == 100) done 
                    @elseif($g->progress >= 50) medium 
                    @else low 
                    @endif">
                    {{ $g->progress }}%
                </span>
            </div>

            <div class="cell actions">
                <a href="/goal/edit/{{ $g->id }}" class="edit">Edit</a>
                <a href="/goal/delete/{{ $g->id }}" class="delete">Delete</a>
            </div>
        </div>
        @endforeach

    </div>

</div>

@endsection