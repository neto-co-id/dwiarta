<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ServiceController extends Controller
{
    public function __invoke(Request $request)
    {
        $page = Page::bySlug('layanan')->first();

        if (! $page || ! $page->isAccessibleTo($request)) {
            throw new NotFoundHttpException;
        }

        return view('pages.show', compact('page'));
    }
}
