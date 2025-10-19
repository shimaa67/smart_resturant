<?php

namespace App\Http\Controllers\API\Admin;

use App\Http\Controllers\Controller;
use App\Models\Meal;
use Illuminate\Http\Request;

class MealController extends Controller
{
    public function index()
    {
        return response()->json(Meal::all());
    }

    public function store(Request $request)
    {
        $meal = Meal::create($request->all());
        return response()->json($meal, 201);
    }

    public function update(Request $request, $id)
    {
        $meal = Meal::findOrFail($id);
        $meal->update($request->all());
        return response()->json($meal);
    }

    public function destroy($id)
    {
        Meal::destroy($id);
        return response()->json(['message' => 'Meal deleted']);
    }
}
