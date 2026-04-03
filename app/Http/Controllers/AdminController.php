<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    // ─── Auth ──────────────────────────────────────────────────────────────────

    public function loginForm()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password) && $user->is_admin) {
            session(['admin_logged_in' => true, 'admin_user' => $user->name]);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials.'])->withInput();
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['admin_logged_in', 'admin_user']);
        return redirect()->route('admin.login');
    }

    // ─── Dashboard ─────────────────────────────────────────────────────────────

    public function dashboard()
    {
        $stats = [
            'total_leads'     => Lead::count(),
            'new_leads_today' => Lead::whereDate('created_at', today())->count(),
            'total_posts'     => Post::count(),
            'published_posts' => Post::published()->count(),
        ];
        $recentLeads = Lead::latest()->take(5)->get();
        return view('admin.dashboard', compact('stats', 'recentLeads'));
    }

    // ─── Leads ─────────────────────────────────────────────────────────────────

    public function leads()
    {
        $leads = Lead::latest()->paginate(20);
        return view('admin.leads', compact('leads'));
    }

    public function deleteLead(int $id)
    {
        Lead::findOrFail($id)->delete();
        return back()->with('success', 'Lead deleted.');
    }

    // ─── Blog Posts ────────────────────────────────────────────────────────────

    public function posts()
    {
        $posts = Post::latest()->paginate(15);
        return view('admin.posts', compact('posts'));
    }

    public function createPost()
    {
        return view('admin.post-form', ['post' => null]);
    }

    public function storePost(Request $request)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'slug'             => 'nullable|string|max:255|unique:posts,slug',
            'excerpt'          => 'required|string|max:500',
            'content'          => 'required|string',
            'image'            => 'nullable|url|max:500',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'status'           => 'required|in:draft,published',
            'published_at'     => 'nullable|date',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        Post::create($data);

        return redirect()->route('admin.posts')->with('success', 'Post created successfully.');
    }

    public function editPost(int $id)
    {
        $post = Post::findOrFail($id);
        return view('admin.post-form', compact('post'));
    }

    public function updatePost(Request $request, int $id)
    {
        $post = Post::findOrFail($id);

        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'slug'             => 'nullable|string|max:255|unique:posts,slug,' . $id,
            'excerpt'          => 'required|string|max:500',
            'content'          => 'required|string',
            'image'            => 'nullable|url|max:500',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'status'           => 'required|in:draft,published',
            'published_at'     => 'nullable|date',
        ]);

        if ($data['status'] === 'published' && empty($post->published_at)) {
            $data['published_at'] = now();
        }

        $post->update($data);

        return redirect()->route('admin.posts')->with('success', 'Post updated successfully.');
    }

    public function deletePost(int $id)
    {
        Post::findOrFail($id)->delete();
        return back()->with('success', 'Post deleted.');
    }
}
