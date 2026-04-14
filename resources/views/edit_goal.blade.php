@extends('layouts.app')

@section('content')

<style>
.wrapper {
    width: 100%;
    max-width: 1100px;
    display: flex;
    gap: 30px;
}

/* LEFT FORM */
.card {
    flex: 1;
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.title {
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 20px;
    color: #1E3A8A;
}

input {
    width: 100%;
    padding: 12px;
    margin-bottom: 12px;
    border-radius: 10px;
    border: none;
    background: #F3F4F6;
}

.btn {
    width: 100%;
    padding: 12px;
    background: #10B981;
    color: white;
    border: none;
    border-radius: 10px;
    cursor: pointer;
}

.back {
    display: block;
    text-align: center;
    margin-top: 10px;
    color: #3B82F6;
    text-decoration: none;
}

/* RIGHT LIST */
.side {
    width: 300px;
    background: white;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.side h3 {
    margin-bottom: 15px;
}

.goal-item {
    background: #F3F4F6;
    padding: 10px;
    border-radius: 10px;
    margin-bottom: 10px;
}

.progress-bar {
    height: 8px;
    background: #ddd;
    border-radius: 10px;
    margin-top: 5px;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    background: #3B82F6;
}
</style>

<div class="wrapper">

    <!-- LEFT -->
    <div class="card">
        <div class="title">✏️ Edit Goal</div>

        <form action="/goal/update/{{ $goal->id }}" method="POST">
            @csrf

            <input type="text" name="nama" value="{{ $goal->nama }}">
            <input type="text" name="target" value="{{ $goal->target }}">
            <input type="date" name="deadline" value="{{ $goal->deadline }}">
            <input type="number" name="progress" value="{{ $goal->progress }}">

            <button class="btn">Update</button>
        </form>

        <a href="/goals" class="back">← Kembali</a>
    </div>

    <!-- RIGHT -->
    <div class="side">
        <h3>📊 Goals List</h3>

        @foreach($goals as $g)
        <div class="goal-item">
            <b>{{ $g->nama }}</b><br>
            <small>{{ $g->target }}</small>

            <div class="progress-bar">
                <div class="progress-fill" style="width: {{ $g->progress }}%"></div>
            </div>
        </div>
        @endforeach

    </div>

</div>

@endsection