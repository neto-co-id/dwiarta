<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class PortfolioController extends Controller
{
    public function __invoke(Request $request)
    {
        $page = Page::bySlug('portofolio')->first();

        if (! $page || ! $page->isAccessibleTo($request)) {
            throw new NotFoundHttpException;
        }

        return view('pages.show', compact('page'));
    }
}
