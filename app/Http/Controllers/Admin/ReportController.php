<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Report;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::with('user','category')->latest()->get();
        $categories = Category::all();
        return view('admin.report', compact('reports','categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'=>'required|exists:categories,id',
            'title'=>'required|string|max:255',
            'description'=>'required|string',
            'photo'=>'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $photoPath = $request->file('photo') ? $request->file('photo')->store('reports','public') : null;
        Report::create([
            'user_id'=>auth()->id(),
            'category_id'=>$request->category_id,
            'title'=>$request->title,
            'description'=>$request->description,
            'photo'=>$photoPath,
            'status'=>'menunggu',
        ]);


        return redirect()->back()->with('success','Laporan berhasil ditambahkan');
    }

    public function edit(Report $report)
    {
        $categories = Category::all();
        return view('admin.report_edit', compact('report','categories'));
    }

    public function update(Request $request, Report $report)
    {
        $request->validate([
            'category_id'=>'required|exists:categories,id',
            'title'=>'required|string|max:255',
            'description'=>'required|string',
            'status'=>'required|in:menunggu,diproses,selesai',
            'photo'=>'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if($request->hasFile('photo')){
            if($report->photo){
                Storage::disk('public')->delete($report->photo);
            }
            $report->photo = $request->file('photo')->store('reports','public');
        }

        $report->update([
            'category_id'=>$request->category_id,
            'title'=>$request->title,
            'description'=>$request->description,
            'status'=>$request->status,
        ]);

        return redirect()->back()->with('success','Laporan berhasil diperbarui');
    }

    public function destroy(Report $report)
    {
        if($report->photo){
            Storage::disk('public')->delete($report->photo);
        }
        $report->delete();
        return redirect()->back()->with('success','Laporan berhasil dihapus');
    }
}
