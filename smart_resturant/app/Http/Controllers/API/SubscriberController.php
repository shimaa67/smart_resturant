<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subscriber;
class SubscriberController extends Controller
{
    public function index()
    {
        return response()->json(Subscriber::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:subscribers,email',
        ]);

        $subscriber = Subscriber::create($validated);

        return response()->json(['message' => 'Subscribed successfully', 'data' => $subscriber]);
    }

    public function destroy($id)
    {
        Subscriber::destroy($id);
        return response()->json(['message' => 'Subscriber deleted']);
    }
}

