<?php 

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\DataPeminjam;
use App\Models\Item;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa = DataPeminjam::where('role', 'peminjam')->count();
        $totalItem   = Item::count();
        $totalPinjam = Peminjaman::count();

        return view('admin.dashboard', compact('totalSiswa', 'totalItem', 'totalPinjam'));
    }
}

?>