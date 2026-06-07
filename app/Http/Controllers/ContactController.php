<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('pages.contact');
    }

    public function submit(Request $request)
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'min:3', 'max:120'],
            'email'   => ['required', 'email', 'max:160'],
            'phone'   => ['nullable', 'string', 'max:40'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ], attributes: [
            'name'    => 'ad soyad',
            'email'   => 'e-posta',
            'phone'   => 'telefon',
            'message' => 'mesaj',
        ]);

        // Demo: mesaj log'a yazılır. Production'da mail/DB'ye yönlendirilebilir.
        logger()->info('İletişim formu', $data);

        return back()->with('contact_sent', true);
    }
}
