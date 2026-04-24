<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Rating;

class RatingController extends Controller
{
    public function store(Request $request)
    {
        $rating = Rating::create([
            'sesi_id' => $request->sesi_id,
            'nilai' => $request->nilai,
            'komentar' => $request->komentar
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Rating berhasil ditambahkan',
            'data' => $rating
        ], 201);
    }

    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'Data rating berhasil diambil',
            'data' => Rating::all()
        ]);
    }
}