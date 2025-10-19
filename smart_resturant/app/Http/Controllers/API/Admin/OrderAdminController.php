<?php

namespace App\Http\Controllers\API\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderAdminController extends Controller
{
    // عرض جميع الطلبات
    public function index()
    {
        $orders = Order::with('items', 'user')->latest()->get();
        return response()->json($orders);
    }

    // عرض تفاصيل طلب محدد
    public function show($id)
    {
        $order = Order::with('items', 'user')->find($id);

        if (!$order) {
            return response()->json(['message' => 'الطلب غير موجود'], 404);
        }

        return response()->json($order);
    }

    // تحديث حالة الطلب (مثلاً: قيد التنفيذ، مكتمل، ملغي)
    public function update(Request $request, $id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json(['message' => 'الطلب غير موجود'], 404);
        }

        $request->validate([
            'status' => 'required|string|in:pending,processing,completed,canceled',
        ]);

        $order->update([
            'status' => $request->status
        ]);

        return response()->json([
            'message' => 'تم تحديث حالة الطلب بنجاح',
            'order' => $order
        ]);
    }

    // حذف طلب
    public function destroy($id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json(['message' => 'الطلب غير موجود'], 404);
        }

        $order->delete();

        return response()->json(['message' => 'تم حذف الطلب بنجاح']);
    }
}
