<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Setting;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $page = Page::bySlug('kontak')->first();

        if (! $page || ! $page->isAccessibleTo($request)) {
            throw new NotFoundHttpException;
        }

        return view('pages.show', compact('page'));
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
