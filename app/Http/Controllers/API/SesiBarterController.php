<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SesiBarter;

class SesiBarterController extends Controller
{
    public function store(Request $request)
    {
        $sesi = SesiBarter::create([
            'skill_id' => $request->skill_id,
            'mentor_id' => $request->mentor_id,
            'mentee_id' => $request->mentee_id,
            'catatan' => $request->catatan,
            'status' => 'menunggu'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan barter berhasil',
            'data' => $sesi
        ], 201);
    }

    public function approve($id)
    {
        $sesi = SesiBarter::findOrFail($id);
        $sesi->update(['status' => 'disetujui']);

        return response()->json([
            'success' => true,
            'message' => 'Sesi barter disetujui',
            'data' => $sesi
        ]);
    }

    public function schedule(Request $request, $id)
    {
        $sesi = SesiBarter::findOrFail($id);

        $sesi->update([
            'tanggal' => $request->tanggal,
            'jam' => $request->jam,
            'durasi' => $request->durasi
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Jadwal berhasil ditentukan',
            'data' => $sesi
        ]);
    }

    public function finish($id)
    {
        $sesi = SesiBarter::findOrFail($id);
        $sesi->update(['status' => 'selesai']);

        return response()->json([
            'success' => true,
            'message' => 'Sesi barter selesai',
            'data' => $sesi
        ]);
    }
}
