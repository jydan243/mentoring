<?php

namespace App\Http\Controllers;
use App\Models\Materi;

use Illuminate\Http\Request;

class MateriController extends Controller
{
public function index()
{
    $materi = Materi::all();

    return view('materi', compact('materi'));
}
    public function store(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:pdf,ppt,pptx|max:5120'
    ]);

    $file = $request->file('file');
    $filename = time().'_'.$file->getClientOriginalName();

    $file->storeAs('public/materi', $filename);

    Materi::create([
        'judul' => $request->judul,
        'kategori' => $request->kategori,
        'file' => $filename
    ]);

    return redirect()->back()->with('success', 'Materi berhasil diupload');
}
}
