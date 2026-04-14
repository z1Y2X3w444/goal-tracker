<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Goal;


class GoalController extends Controller
{
    public function index()
    {
        $goals = Goal::all();
        return view('dashboard', compact('goals'));
    }

    public function create()
    {
        return view('create_goal');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'target' => 'required',
            'deadline' => 'required',
            'progress' => 'required|numeric'
        ]);

        Goal::create([
            'nama' => $request->nama,
            'target' => $request->target,
            'deadline' => $request->deadline,
            'progress' => $request->progress
        ]);

        return redirect('/dashboard')->with('success', 'Goal berhasil ditambah!');
    }

    public function edit($id)
    {
        $goal = Goal::find($id);
        $goals = Goal::all();
        return view('edit_goal', compact('goal','goals'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'target' => 'required',
            'deadline' => 'required',
            'progress' => 'required|numeric'
        ]);

        $goal = Goal::findOrFail($id);

        $goal->update([
            'nama' => $request->nama,
            'target' => $request->target,
            'deadline' => $request->deadline,
            'progress' => $request->progress
        ]);

        return redirect('/dashboard')->with('success', 'Goal berhasil diupdate!');
    }

    public function delete($id)
    {
        $goal = Goal::findOrFail($id);
        $goal->delete();

        return redirect('/dashboard')->with('success', 'Goal berhasil dihapus!');
    }
    public function goals()
    {
    $goals = Goal::all();
    return view('goals', compact('goals'));
    }

    public function info()
{
    $goals = Goal::all();

    $total = $goals->count();
    $done = $goals->where('progress', 100)->count();
    $progress = $goals->where('progress','<',100)->count();

    return view('info', compact('total','done','progress','goals'));
}

    public function progress() 
{
    $goals = Goal::all();
    return view('progress', compact('goals'));
}

private function getUser()
{
    if (!Storage::exists('user.json')) {
        $default = [
            "name" => "User Goal Tracker",
            "email" => "user@gmail.com",
            "photo" => "dip.jpeg"
        ];

        Storage::put('user.json', json_encode($default));
    }

    $data = Storage::get('user.json');
    return json_decode($data);
}

// 🔹 Simpan user ke file
private function saveUser($data)
{
    Storage::put('user.json', json_encode($data));
}

// 🔹 PROFILE
public function profile()
{
    $user = $this->getUser();
    $goals = \App\Models\Goal::all();

    return view('profile', compact('user','goals'));
}

// 🔹 HALAMAN EDIT
public function editProfile()
{
    $user = $this->getUser();
    return view('edit_profile', compact('user'));
}

// 🔹 UPDATE PROFILE
public function updateProfile(Request $request)
{
    $user = $this->getUser();

    // 🔥 TAMBAH INI
    $user->name = $request->name;
    $user->email = $request->email;

    // upload foto
    if ($request->hasFile('photo')) {
        $file = $request->file('photo');
        $filename = time().'.'.$file->getClientOriginalExtension();

        $file->move(public_path('images'), $filename);

        $user->photo = $filename;
    }

    $this->saveUser($user);

    return redirect('/profile')->with('success','Profile berhasil di update!');
}

}