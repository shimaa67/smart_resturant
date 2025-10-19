<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        // نبدأ الاستعلام من جدول المنيوهات
        $query = Menu::withCount('reviews') // نحسب عدد الريفيوز
                     ->withAvg('reviews', 'rating'); // نحسب متوسط التقييم

        // لو المستخدم اختار تصنيف معين نفلتر النتائج
        if ($request->has('category') && !empty($request->category)) {
            $query->where('category', $request->category);
        }

        // نرجع كل المنيوهات مع العدد والمتوسط
        return response()->json($query->get());
    }

    public function show($id)
    {
        // نجيب الوجبة مع الريفيوهات وعددها ومتوسط تقييمها
        $menu = Menu::with(['reviews'])
                    ->withCount('reviews')
                    ->withAvg('reviews', 'rating')
                    ->find($id);

        // لو الوجبة مش موجودة
        if (!$menu) {
            return response()->json(['message' => 'الوجبة غير موجودة'], 404);
        }

        return response()->json([
            'menu' => $menu,
            'average_rating' => round($menu->reviews_avg_rating ?? 0, 1),
            'reviews_count' => $menu->reviews_count,
            'reviews' => $menu->reviews
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric',
            'category' => 'required|string',
            'image' => 'required|image|max:2048'
        ]);

        $imageName = time() . '_' . $request->image->getClientOriginalName();
        $request->image->move(public_path('images'), $imageName);

        Menu::create([
            'name' => $request->name,
            'price' => $request->price,
            'category' => $request->category,
            'image' => $imageName
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة العنصر بنجاح!',
            'toastr' => [
                'type' => 'success',
                'message' => 'تم إضافة العنصر بنجاح!'
            ]
        ]);
    }

    public function update(Request $request, $id)
    {
        $meal = Menu::findOrFail($id);

        $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric',
            'category' => 'required|string',
            'image' => 'nullable|image|max:2048'
        ]);

        $meal->name = $request->name;
        $meal->price = $request->price;
        $meal->category = $request->category;

        if ($request->hasFile('image')) {
            if ($meal->image && file_exists(public_path('images/' . $meal->image))) {
                @unlink(public_path('images/' . $meal->image));
            }

            $imageName = time() . '_' . $request->image->getClientOriginalName();
            $request->image->move(public_path('images'), $imageName);
            $meal->image = $imageName;
        }

        $meal->save();

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث العنصر بنجاح!',
            'toastr' => [
                'type' => 'success',
                'message' => 'تم تحديث العنصر بنجاح!'
            ]
        ]);
    }

    public function destroy($id)
    {
        $meal = Menu::findOrFail($id);

        if ($meal->image && file_exists(public_path('images/' . $meal->image))) {
            @unlink(public_path('images/' . $meal->image));
        }

        $meal->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف العنصر بنجاح!',
            'toastr' => [
                'type' => 'success',
                'message' => 'تم حذف العنصر بنجاح!'
            ]
        ]);
    }
}
