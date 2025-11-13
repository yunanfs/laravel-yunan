<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        //all digunakan untuk mengambil semua data dari model User
        $users = User::all();

        //compact digunakan untuk mengirim data ke view
        return view('welcome', compact('users'));
    }

    public function show($id)
    {
        // find or fail digunakan untuk mencari data berdasarkan id, jika tidak ditemukan akan menampilkan error 404
        $user= User::findorFail($id);

        return view('user-detail', compact('user'));
    }
}
