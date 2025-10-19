<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Menu;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // عرض جميع الريفيوهات الخاصة بأكلة معينة
    public function index($menu_id)
    {
        $menu = Menu::with('reviews')->find($menu_id);
        if (!$menu) {
            return response()->json(['message' => 'الوجبة غير موجودة'], 404);
        }

        return response()->json([
            'menu' => $menu->name,
            'reviews' => $menu->reviews
        ]);
    }

    // إضافة ريفيو جديد
    public function store(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
            'customer_name' => 'nullable|string|max:50'
        ]);

        $review = Review::create([
            'menu_id' => $request->menu_id,
            'customer_name' => $request->customer_name ?? 'زائر',
            'rating' => $request->rating,
            'comment' => $request->comment
        ]);

        return response()->json([
            'message' => 'تم إضافة التقييم بنجاح!',
            'review' => $review
        ]);
    }



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
