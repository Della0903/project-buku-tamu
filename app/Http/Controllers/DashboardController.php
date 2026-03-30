<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        $data = array(
            "title"                 => "Dashboard",
            "menuDashboard"         => "active",
            "jumlahUser"            => User::count(),
            "jumlahAdmin"           => User::where('role','Admin')->count(),
            "jumlahPetugas"         => User::where('role','Petugas')->count(),
            "jumlahAkunaktif"       => User::where('role','Petugas')->where('status','Aktif')->count(),
            "jumlahAkunnonaktif"    => User::where('role','Petugas')->where('status','Nonaktif')->count(),
            "jumlahTamu"            => Tamu::count(),
        );

        return view('dashboard', $data);
    }
}
