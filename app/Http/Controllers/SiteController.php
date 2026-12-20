<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Post;

class SiteController extends Controller
{
    public function home()
    {
        $page = Page::where('slug', 'home')->with('pageBlocks.block')->firstOrFail();

        return view('site.page', compact('page'));
    }

    public function page(string $slug)
    {
        $page = Page::published()->where('slug', $slug)->with('pageBlocks.block')->firstOrFail();

        return view('site.page', compact('page'));
    }

    public function blog()
    {
        return view('site.blog', ['posts' => Post::published()->latest('published_at')->paginate(9)]);
    }

    public function post(string $slug)
    {
        $post = Post::published()->with('author')->where('slug', $slug)->firstOrFail();

        return view('site.post', compact('post'));
    }
}
