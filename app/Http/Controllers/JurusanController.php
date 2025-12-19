<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function index()
    {
        return view('jurusan.index', [
            'jurusans' => Jurusan::all()
        ]);
    }

    public function create()
    {
        return view('jurusan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_jurusan' => 'required',
            'nama_dekan' => 'required',
            'jumlah_mahasiswa' => 'required|integer|min:10',
            'file' => 'nullable|mimes:pdf,jpg,png|max:2048'
        ]);

        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('jurusan', 'public');
        }

        Jurusan::create($data);

        return redirect()->route('jurusan.index')
            ->with('success', 'Data jurusan berhasil ditambahkan');
    }
}
