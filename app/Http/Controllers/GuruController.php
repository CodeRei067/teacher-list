<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    
    public function index()
    {
         $data = Guru::all();
        return view('index', compact('data'));
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
         $request->validate([
        'kog',
        'nama',
        'jk',
        'mapel',
        'stats',
        'nohp',
    ]);

     $num = $request -> nohp;
      if (substr($num, 0, 1) !== '0'){
        $num = '0'.$num;
      }

      $request -> merge([
        'nohp' => $num
      ]);

    Guru::create($request->all());
    return redirect()->route('guru.index')->with('success', 'Data Guru Berhaasil Ditambahkan');
    }

    public function guruDelete($id)
    {
        $data = Guru::find($id);
        $data->delete();
        return redirect()->route('guru.index')->with('success', 'Data Guru Berhasil Dihapus');
    } 

    public function editData($id)
    {
      $data = Guru::find($id);
      return view ('edit', compact('data'));
    }

    public function updateData(Request $request, $id)
    {
      $data = Guru::find($id);
      $data->update($request->all());
      return redirect()->route('guru.index')->with('success', 'Data Guru Berhasil Diedit');
    }

}
