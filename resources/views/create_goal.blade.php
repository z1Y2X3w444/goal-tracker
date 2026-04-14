@extends('layouts.app')

@section('content')

<style>
    .wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100%;
    }

    .card {
        background: white;
        padding: 30px;
        border-radius: 15px;
        width: 400px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    h2 {
        margin-bottom: 20px;
        color: #1E3A8A;
    }

    label {
        font-size: 14px;
        color: #444;
    }

    input {
        width: 100%;
        padding: 12px;
        margin-top: 8px;
        margin-bottom: 15px;
        border-radius: 10px;
        border: none;
        background: #F3F4F6;
        outline: none;
    }

    input:focus {
        background: #DBEAFE;
    }

    .btn {
        width: 100%;
        padding: 12px;
        background: #3B82F6;
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn:hover {
        opacity: 0.9;
    }

    .back {
        display: block;
        margin-top: 15px;
        text-align: center;
        text-decoration: none;
        color: #3B82F6;
    }
</style>

<div class="wrapper">

    <div class="card">
        <h2>Tambah Goal</h2>

        <form action="/goal/store" method="POST">
            @csrf

            <label>Nama Goal</label>
            <input type="text" name="nama" placeholder="Contoh: Belajar Laravel" required>

            <label>Target</label>
            <input type="text" name="target" placeholder="Contoh: 10 Materi" required>

            <label>Deadline</label>
            <input type="date" name="deadline" required>

            <label>Progress (%)</label>
            <input type="number" name="progress" placeholder="0 - 100" required>

            <button type="submit" class="btn">Simpan</button>
        </form>

        <a href="/goals" class="back">← Kembali</a>
    </div>

</div>

@endsection