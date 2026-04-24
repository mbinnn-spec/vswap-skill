<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Chat;

class ChatController extends Controller
{
    public function store(Request $request)
    {
        $chat = Chat::create([
            'sesi_id' => $request->sesi_id,
            'pengirim_id' => $request->pengirim_id,
            'pesan' => $request->pesan,
            'waktu' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil dikirim',
            'data' => $chat
        ], 201);
    }

    public function getBySesi($sesi_id)
    {
        $chat = Chat::where('sesi_id', $sesi_id)->get();

        return response()->json([
            'success' => true,
            'message' => 'Chat berhasil diambil',
            'data' => $chat
        ]);
    }
}
