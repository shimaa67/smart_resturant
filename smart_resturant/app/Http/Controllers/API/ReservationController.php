<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function store(Request $request)
    {
        // التحقق من صحة البيانات قبل الإنشاء
        $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'guests' => 'required|integer|min:1',
            'date' => 'required|date',
            'time' => 'required',
            'message' => 'nullable|string|max:255',
        ]);

        // إنشاء الحجز
        $reservation = Reservation::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'guests' => $request->guests,
            'date' => $request->date,
            'time' => $request->time,
            'notes' => $request->notes,
        ]);

        // نرجع استجابة مع toastr للواجهة
        return response()->json([
            'success' => true,
            'message' => 'تم إرسال الحجز بنجاح!',
            'toastr' => [
                'type' => 'success',
                'message' => 'تم إرسال الحجز بنجاح!',
                'title' => 'نجاح العملية'
            ],
            'reservation' => $reservation
        ], 201);
    }

    public function index()
    {
        return response()->json(Reservation::all());
    }
}
