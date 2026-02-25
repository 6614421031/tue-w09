<?php

namespace App\Http\Controllers;

use App\Models\Manga;
use App\Models\Publisher;
use Illuminate\Http\Request;

class MangaController extends Controller
{
    public function index()
    {
        $mangas = Manga::with('publisher')->orderBy('id', 'desc')->get();
        return view('manga.index', compact('mangas'));
    }

    public function create()
    {
        $publishers = Publisher::orderBy('pbl_name')->get();
        return view('manga.create', compact('publishers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mng_name_th' => 'required|string|max:200',
            'mng_volume'  => 'required|integer|min:1',
            'mng_price'   => 'required|integer|min:0',
            'mng_year'    => 'required|integer|min:1900|max:2100',
            'mng_pbl_id'  => 'required|exists:publishers,id',
        ]);

        Manga::create($validated);

        return redirect()->route('manga.index')->with('success', 'เพิ่มข้อมูลสำเร็จ');
    }

    public function edit($id)
    {
        $manga = Manga::findOrFail($id);
        $publishers = Publisher::orderBy('pbl_name')->get();
        return view('manga.edit', compact('manga', 'publishers'));
    }

    public function update(Request $request, $id)
    {
        $manga = Manga::findOrFail($id);

        $validated = $request->validate([
            'mng_name_th' => 'required|string|max:200',
            'mng_volume'  => 'required|integer|min:1',
            'mng_price'   => 'required|integer|min:0',
            'mng_year'    => 'required|integer|min:1900|max:2100',
            'mng_pbl_id'  => 'required|exists:publishers,id',
        ]);

        $manga->update($validated);

        return redirect()->route('manga.index')->with('success', 'แก้ไขข้อมูลสำเร็จ');
    }

    public function destroy($id)
    {
        Manga::findOrFail($id)->delete();
        return redirect()->route('manga.index')->with('success', 'ลบข้อมูลสำเร็จ');
    }
}
