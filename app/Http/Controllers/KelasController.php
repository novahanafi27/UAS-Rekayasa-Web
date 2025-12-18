<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;

class KelasController extends Controller
{
    public function create(Request $request)
    {
        $data = Kelas::create($request->all());

        return response()->json([
            'message' => 'Data kelas berhasil ditambahkan',
            'data' => $data
        ]);
    }

    public function read()
    {
        return response()->json(Kelas::all());
    }

    public function update(Request $request)
    {
        $kelas = Kelas::find($request->id);

        if (!$kelas) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $kelas->update($request->all());

        return response()->json([
            'message' => 'Data kelas berhasil diupdate',
            'data' => $kelas
        ]);
    }

    public function delete(Request $request)
    {
        Kelas::destroy($request->id);

        return response()->json([
            'message' => 'Data kelas berhasil dihapus'
        ]);
    }
}
