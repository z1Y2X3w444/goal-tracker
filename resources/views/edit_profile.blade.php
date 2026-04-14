@extends('layouts.app')

@section('content')

<div style="padding:30px; display:flex; justify-content:center;">

    <div style="width:400px; background:white; padding:25px; border-radius:15px; box-shadow:0 10px 25px rgba(0,0,0,0.05);">

        <h2>Edit Profile</h2>

        <form action="/profile/update" method="POST" enctype="multipart/form-data">
            @csrf

            <label>Nama</label>
            <input type="text" name="name" value="{{ $user->name }}"
                   style="width:100%; padding:10px; margin:10px 0; border-radius:8px; border:1px solid #ddd;">

            <label>Email</label>
            <input type="email" name="email" value="{{ $user->email }}"
                   style="width:100%; padding:10px; margin:10px 0; border-radius:8px; border:1px solid #ddd;">

            <label>Foto</label>
            <input type="file" name="photo" style="margin:10px 0;">

            <button style="width:100%; padding:10px; background:#3B82F6; color:white; border:none; border-radius:8px;">
                Simpan
            </button>

        </form>

    </div>

</div>

@endsection