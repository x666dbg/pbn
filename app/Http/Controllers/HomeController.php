<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class HomeController extends Controller
{
    public function sitemap()
    {
        $site = app('currentSite');
        $sitemap = Sitemap::create();

        // Add home page
        $sitemap->add(Url::create(route('home')));

        // Add posts
        $posts = $site->posts()->where('is_published', true)->latest()->get();
        foreach ($posts as $post) {
            $sitemap->add(Url::create(route('post.show', $post->slug))
                ->setLastModificationDate($post->updated_at));
        }

        return $sitemap->toResponse(request());
    }

    public function feed()
    {
        $site = app('currentSite');
        $posts = $site->posts()->where('is_published', true)->latest()->limit(50)->get();

        return response()
            ->view('rss', compact('site', 'posts'))
            ->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        $site = app('currentSite');
        $content = "User-agent: *\n";
        $content .= "Allow: /\n";
        $content .= "Disallow: /admin/\n";
        $content .= "Sitemap: " . route('sitemap') . "\n";

        return response($content, 200)
            ->header('Content-Type', 'text/plain');
    }

    public function storeComment(Request $request, $slug)
    {
        $site = app('currentSite');
        $post = $site->posts()->where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'content' => 'required|string|max:1000',
        ]);

        $post->comments()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'content' => $validated['content'],
            'status' => 'pending',
        ]);

        return back()->with('success', 'Komentar Anda telah dikirim dan menunggu moderasi.');
    }

    public function index()
    {
        $site = app('currentSite');
        $posts = $site->posts()->where('is_published', true)->latest()->get();
        $theme = $site->theme;

        return view("themes.{$theme}.home", compact('posts'));
    }

    public function show($slug)
    {
        $site = app('currentSite');
        $post = $site->posts()->where('slug', $slug)->where('is_published', true)->firstOrFail();
        
        // Get related posts (excluding current post)
        $relatedPosts = $site->posts()
            ->where('id', '!=', $post->id)
            ->where('is_published', true)
            ->latest()
            ->limit(3)
            ->get();
        
        $theme = $site->theme;

        return view("themes.{$theme}.show", compact('post', 'relatedPosts'));
    }
}