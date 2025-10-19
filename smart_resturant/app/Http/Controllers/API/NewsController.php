<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\News;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;

class NewsController extends Controller
{
    // عرض كل الأخبار
    public function index()
    {
        try {
            $news = News::orderBy('publish_date', 'desc')->get();

            // إضافة رابط الصورة الكامل من public/images
            $news->transform(function($item) {
                if ($item->image) {
                    $item->image_url = asset('images/news/' . $item->image);
                } else {
                    $item->image_url = null;
                }
                return $item;
            });

            return response()->json([
                'success' => true,
                'data' => $news
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'فشل في جلب الأخبار',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // عرض خبر واحد
    public function show($id)
    {
        try {
            $news = News::findOrFail($id);

            if ($news->image) {
                $news->image_url = asset('images/news/' . $news->image);
            } else {
                $news->image_url = null;
            }

            return response()->json([
                'success' => true,
                'data' => $news
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'الخبر غير موجود'
            ], 404);
        }
    }

    // إنشاء خبر جديد
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'category' => 'nullable|string|max:100',
                'publish_date' => 'nullable|date',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120' // 5MB
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'بيانات غير صالحة',
                    'errors' => $validator->errors()
                ], 422);
            }

            $news = new News();
            $news->title = $request->title;
            $news->description = $request->description;
            $news->category = $request->category;
            $news->publish_date = $request->publish_date;

            // معالجة رفع الصورة إلى public/images/news
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

                // حفظ الصورة في public/images/news
                $file->move(public_path('images/news'), $filename);
                $news->image = $filename;
            }

            $news->save();

            // إضافة رابط الصورة للرد
            if ($news->image) {
                $news->image_url = asset('images/news/' . $news->image);
            }

            return response()->json([
                'success' => true,
                'message' => 'تم إضافة الخبر بنجاح',
                'data' => $news
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'فشل في إضافة الخبر',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // تحديث الخبر
    public function update(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'title' => 'sometimes|required|string|max:255',
                'description' => 'nullable|string',
                'category' => 'nullable|string|max:100',
                'publish_date' => 'nullable|date',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'بيانات غير صالحة',
                    'errors' => $validator->errors()
                ], 422);
            }

            $news = News::findOrFail($id);
            $news->title = $request->title ?? $news->title;
            $news->description = $request->description ?? $news->description;
            $news->category = $request->category ?? $news->category;
            $news->publish_date = $request->publish_date ?? $news->publish_date;

            // معالجة رفع الصورة الجديدة
            if ($request->hasFile('image')) {
                // حذف الصورة القديمة إذا كانت موجودة
                if ($news->image && file_exists(public_path('images/news/' . $news->image))) {
                    unlink(public_path('images/news/' . $news->image));
                }

                $file = $request->file('image');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('images/news'), $filename);
                $news->image = $filename;
            }

            $news->save();

            // إضافة رابط الصورة للرد
            if ($news->image) {
                $news->image_url = asset('images/news/' . $news->image);
            }

            return response()->json([
                'success' => true,
                'message' => 'تم تحديث الخبر بنجاح',
                'data' => $news
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'فشل في تحديث الخبر',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // حذف الخبر
    public function destroy($id)
    {
        try {
            $news = News::findOrFail($id);

            // حذف الصورة إذا كانت موجودة
            if ($news->image && file_exists(public_path('images/news/' . $news->image))) {
                unlink(public_path('images/news/' . $news->image));
            }

            $news->delete();

            return response()->json([
                'success' => true,
                'message' => 'تم حذف الخبر بنجاح'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'فشل في حذف الخبر',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
