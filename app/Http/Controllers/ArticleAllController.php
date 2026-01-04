<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Article, Banner};

class ArticleAllController extends Controller
{

    public function index(Request $request)
    {
        $search = $request->input('search');
        $articles = Article::with('user')
            ->when($search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(6);
        return view('components.pages.ArticlesAll', [
            'articles' => $articles,
            'title' => 'Articles',
            'banners' => Banner::latest()->get(),
        ]);
    }

    public function show($slug)
    {
        $article = Article::where('slug', $slug)->firstOrFail();
        $banners = Banner::latest()->get();
        return view('components.pages.ArticlesDetail', compact(['article', 'banners']));
    }
}
