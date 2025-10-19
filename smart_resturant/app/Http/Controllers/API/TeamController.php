<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class TeamController extends Controller
{
    // عرض جميع أعضاء الفريق
    public function index()
    {
        return response()->json(Team::all());
    }

    // إضافة عضو جديد
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'role' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png',
            'bio' => 'nullable|string',
        ]);

        $filename = null;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
        }

        $team = Team::create([
            'name' => $request->name,
            'role' => $request->role,
            'image' => $filename,
            'bio' => $request->bio,
        ]);

        return response()->json($team, 201);
    }

    // تحديث بيانات العضو
    public function update(Request $request, Team $team)
    {
        $request->validate([
            'name' => 'required|string',
            'role' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png',
            'bio' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
            if ($team->image && File::exists(public_path('images/' . $team->image))) {
                File::delete(public_path('images/' . $team->image));
            }
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $team->image = $filename;
        }

        $team->update([
            'name' => $request->name,
            'role' => $request->role,
            'bio' => $request->bio,
        ]);

        return response()->json($team);
    }

    // حذف عضو
    public function destroy(Team $team)
    {
        if ($team->image && File::exists(public_path('images/' . $team->image))) {
            File::delete(public_path('images/' . $team->image));
        }
        $team->delete();
        return response()->json(['message' => 'Team member deleted']);
    }
}
