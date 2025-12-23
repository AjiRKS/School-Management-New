<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OrangTua;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OrangTuaController extends Controller
{
    public function index()
    {
        $orangTuas = OrangTua::with('siswa')->get();
        return response()->json($orangTuas);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'siswa_id' => 'required|exists:siswas,id|unique:orang_tuas,siswa_id',
            'nama_ayah' => 'required|string|max:255',
            'nama_ibu' => 'required|string|max:255',
            'pekerjaan_ayah' => 'nullable|string|max:255',
            'pekerjaan_ibu' => 'nullable|string|max:255',
            'no_telepon_ayah' => 'nullable|string|max:20',
            'no_telepon_ibu' => 'nullable|string|max:20',
            'alamat' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $orangTua = OrangTua::create($request->all());
        return response()->json($orangTua, 201);
    }

    public function show($id)
    {
        $orangTua = OrangTua::with('siswa')->findOrFail($id);
        return response()->json($orangTua);
    }

    public function update(Request $request, $id)
    {
        $orangTua = OrangTua::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'siswa_id' => 'required|exists:siswas,id|unique:orang_tuas,siswa_id,' . $id,
            'nama_ayah' => 'required|string|max:255',
            'nama_ibu' => 'required|string|max:255',
            'pekerjaan_ayah' => 'nullable|string|max:255',
            'pekerjaan_ibu' => 'nullable|string|max:255',
            'no_telepon_ayah' => 'nullable|string|max:20',
            'no_telepon_ibu' => 'nullable|string|max:20',
            'alamat' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $orangTua->update($request->all());
        return response()->json($orangTua);
    }

    public function destroy($id)
    {
        $orangTua = OrangTua::findOrFail($id);
        $orangTua->delete();
        return response()->json(['message' => 'Data orang tua berhasil dihapus']);
    }
}