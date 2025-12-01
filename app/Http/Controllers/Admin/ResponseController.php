<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Response;
use App\Models\Report;
use Illuminate\Support\Facades\Auth;

class ResponseController extends Controller
{
    public function index()
    {
        $responses = Response::with('report', 'admin')->latest()->get();
        return view('admin.responses', compact('responses'));
    }

   public function store(Request $request)
    {
        $request->validate([
            'report_id' => 'required|exists:reports,id',
            'message' => 'required|string',
        ]);

        $report = Report::find($request->report_id);


        if($report->status == 'selesai'){
            return redirect()->back()->with('error', 'Laporan ini sudah selesai dan tidak bisa ditanggapi lagi.');
        }


        $response = Response::create([
            'report_id' => $report->id,
            'admin_id' => Auth::id(),
            'message' => $request->message,
        ]);

        $report->status = 'selesai';
        $report->save();

        return redirect()->back()->with('success', 'Tanggapan berhasil ditambahkan dan status laporan diubah menjadi selesai');
    }

}
