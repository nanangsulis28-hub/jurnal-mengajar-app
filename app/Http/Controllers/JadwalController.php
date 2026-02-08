<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class JadwalController extends Controller
{
    public function index()
    {
        // PERHATIKAN: Nama tabel sekarang 'jadwal_pelajaran'
        $jadwals = DB::table('jadwal_pelajaran') 
                    ->where('user_id', Auth::id())
                    ->orderBy('jam_ke', 'asc')
                    ->get();

        return view('jadwal.index', compact('jadwals'));
    }
}