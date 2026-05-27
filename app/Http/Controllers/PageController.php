<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class PageController extends Controller
{
    public function show(Request $request, string $slug)
    {
        $page = Page::bySlug($slug)->first();

        if (! $page || ! $page->isAccessibleTo($request)) {
            throw new NotFoundHttpException;
        }

        return view('pages.show', compact('page'));
    }
}
