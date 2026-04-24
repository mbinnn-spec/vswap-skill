<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Skill;

class SkillController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'Data skill berhasil diambil',
            'data' => Skill::with('user')->get()
        ]);
    }

    public function store(Request $request)
    {
        $skill = Skill::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Skill berhasil ditambahkan',
            'data' => $skill
        ], 201);
    }

    public function show($id)
    {
        $skill = Skill::findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail skill ditemukan',
            'data' => $skill
        ]);
    }

    public function update(Request $request, $id)
    {
        $skill = Skill::findOrFail($id);
        $skill->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Skill berhasil diupdate',
            'data' => $skill
        ]);
    }

    public function destroy($id)
    {
        Skill::destroy($id);

        return response()->json([
            'success' => true,
            'message' => 'Skill berhasil dihapus'
        ]);
    }
}