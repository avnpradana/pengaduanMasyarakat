<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Report;

class DashboardController extends Controller
{
    public function index()
    {
        $totalReports = Report::count();
        $waitingReports = Report::where('status', 'menunggu')->count();
        $processingReports = Report::where('status', 'diproses')->count();
        $completedReports = Report::where('status', 'selesai')->count();

        // Ambil 5 laporan terbaru
        $reports = Report::with(['user','category'])->orderBy('created_at','desc')->limit(5)->get();

        return view('admin.dashboard', compact(
            'totalReports', 
            'waitingReports', 
            'processingReports', 
            'completedReports',
            'reports'
        ));
    }
}
