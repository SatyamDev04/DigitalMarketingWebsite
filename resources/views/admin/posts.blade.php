@extends('layouts.admin')
@section('title', 'Blog Posts')
@section('page-title', 'Blog Posts')

@section('admin-content')
<div class="admin-section">
    <div class="admin-section-header">
        <h2>All Posts ({{ $posts->total() }})</h2>
        <a href="{{ route('admin.posts.create') }}" class="btn-admin-primary"><i class="fas fa-plus"></i> New Post</a>
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr><th>#</th><th>Title</th><th>Slug</th><th>Status</th><th>Published</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($posts as $post)
                <tr>
                    <td>{{ $post->id }}</td>
                    <td>{{ Str::limit($post->title, 55) }}</td>
                    <td><code>{{ $post->slug }}</code></td>
                    <td>
                        <span class="status-badge {{ $post->status === 'published' ? 'status-published' : 'status-draft' }}">
                            {{ ucfirst($post->status) }}
                        </span>
                    </td>
                    <td>{{ $post->published_at?->format('d M Y') ?? '—' }}</td>
                    <td class="actions-cell">
                        @if($post->status === 'published')
                            <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="btn-admin-sm" title="View"><i class="fas fa-eye"></i></a>
                        @endif
                        <a href="{{ route('admin.posts.edit', $post->id) }}" class="btn-admin-sm" title="Edit"><i class="fas fa-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.posts.delete', $post->id) }}" style="display:inline" onsubmit="return confirm('Delete this post permanently?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-delete" title="Delete"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center">No posts yet. <a href="{{ route('admin.posts.create') }}">Create your first post</a>.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrap">{{ $posts->links() }}</div>
</div>
@endsection
