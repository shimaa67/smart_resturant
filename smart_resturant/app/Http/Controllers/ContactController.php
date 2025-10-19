<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
   use App\Models\Contact;
class ContactController extends Controller
{


public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|min:2|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'nullable|string|min:5|max:20',
        'message' => 'required|string|min:3'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    // حفظ البيانات في قاعدة البيانات مباشرة
    $contact = Contact::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'message' => $request->message
    ]);

    return response()->json([
        'success' => true,
        'message' => 'تم استلام رسالتك بنجاح! سنتواصل معك قريباً.',
        'data' => $contact
    ], 201);
}


    // اختياري: دالة لإرجاع كل الرسائل
    public function index()
    {
        $contactsFile = storage_path('app/contacts.json');
        $contacts = [];

        if (file_exists($contactsFile)) {
            $contents = file_get_contents($contactsFile);
            $contacts = json_decode($contents, true) ?? [];
        }

        return response()->json($contacts, 200);
    }
}
