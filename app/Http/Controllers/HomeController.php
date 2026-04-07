<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class HomeController extends Controller
{
    public function index()
    {
        $recentPosts = Post::published()
            ->latest('published_at')
            ->take(3)
            ->get();

        $seo = [
            'title'       => 'NexusGrow Digital — Marketing & Development Agency',
            'description' => 'NexusGrow Digital is a full-service digital marketing and development agency in Gurugram, India. We deliver measurable results through SEO, PPC, social media, web development, mobile apps, and AI solutions. Contact us for a free strategy call.',
            'keywords'    => 'digital marketing agency India, SEO services, Google Ads management, social media marketing, PPC agency Gurugram',
        ];

        return view('pages.home', compact('recentPosts', 'seo'));
    }

    public function sitemap()
    {
        $posts = Post::published()->latest('published_at')->get();

        $content = view('sitemap', compact('posts'))->render();

        return Response::make($content, 200, [
            'Content-Type' => 'application/xml',
        ]);
    }
}
