<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact.index');
    }

    public function submit(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'contact' => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $waNumber = preg_replace('/\D+/', '', (string) Setting::get('contact_wa', ''));

        $text = "Halo Dwiarta, saya {$data['name']} ({$data['contact']}).\n\n{$data['message']}";

        $waUrl = $waNumber
            ? 'https://wa.me/' . $waNumber . '?text=' . rawurlencode($text)
            : null;

        return back()->with([
            'contact_success' => true,
            'wa_url' => $waUrl,
        ]);
    }
}
