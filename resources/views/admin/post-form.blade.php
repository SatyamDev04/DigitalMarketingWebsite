@extends('layouts.admin')
@section('title', $post ? 'Edit Post' : 'New Post')
@section('page-title', $post ? 'Edit Post' : 'Create New Post')

@section('admin-content')
<div class="admin-section">
    <form method="POST" action="{{ $post ? route('admin.posts.update', $post->id) : route('admin.posts.store') }}">
        @csrf
        @if($post) @method('PUT') @endif

        @if($errors->any())
            <div class="admin-alert admin-alert-error">
                <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="form-grid-2">
            <div class="form-group">
                <label>Post Title <span class="required">*</span></label>
                <input type="text" name="title" value="{{ old('title', $post?->title) }}" required placeholder="e.g. 10 SEO Tips for 2025" id="postTitle">
            </div>
            <div class="form-group">
                <label>Slug <small>(auto-generated if blank)</small></label>
                <input type="text" name="slug" value="{{ old('slug', $post?->slug) }}" placeholder="e.g. 10-seo-tips-2025" id="postSlug">
            </div>
        </div>

        <div class="form-group">
            <label>Excerpt / Summary <span class="required">*</span></label>
            <textarea name="excerpt" rows="2" required placeholder="Short description used on blog index and SEO meta description (max 300 chars)" maxlength="500">{{ old('excerpt', $post?->excerpt) }}</textarea>
        </div>

        <div class="form-group">
            <label>Content <span class="required">*</span></label>
            <textarea name="content" id="postContent" rows="18" required placeholder="Full post content. You can use basic HTML tags: &lt;h2&gt;, &lt;h3&gt;, &lt;p&gt;, &lt;ul&gt;, &lt;li&gt;, &lt;strong&gt;, &lt;em&gt;, &lt;a href=&quot;&quot;&gt;">{{ old('content', $post?->content) }}</textarea>
            <small>HTML is supported. Avoid copying from Word — paste as plain text first.</small>
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label>Featured Image URL</label>
                <input type="url" name="image" value="{{ old('image', $post?->image) }}" placeholder="https://example.com/image.jpg">
                <small>Paste a full URL to an image (hosted externally or in /public/images).</small>
            </div>
            <div class="form-group">
                <label>Status <span class="required">*</span></label>
                <select name="status" required>
                    <option value="draft" {{ old('status', $post?->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ old('status', $post?->status) == 'published' ? 'selected' : '' }}>Published</option>
                </select>
            </div>
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label>SEO Title <small>(optional — defaults to post title)</small></label>
                <input type="text" name="meta_title" value="{{ old('meta_title', $post?->meta_title) }}" placeholder="Custom SEO title (max 60 chars)" maxlength="255">
            </div>
            <div class="form-group">
                <label>Published Date</label>
                <input type="datetime-local" name="published_at" value="{{ old('published_at', $post?->published_at?->format('Y-m-d\TH:i')) }}">
            </div>
        </div>

        <div class="form-group">
            <label>SEO Meta Description <small>(optional)</small></label>
            <textarea name="meta_description" rows="2" placeholder="Custom meta description (max 160 chars)" maxlength="500">{{ old('meta_description', $post?->meta_description) }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-admin-primary"><i class="fas fa-save"></i> {{ $post ? 'Update Post' : 'Create Post' }}</button>
            <a href="{{ route('admin.posts') }}" class="btn-admin-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
// Auto-generate slug from title
document.getElementById('postTitle')?.addEventListener('input', function() {
    const slugField = document.getElementById('postSlug');
    if (!slugField.dataset.manual) {
        slugField.value = this.value
            .toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .trim()
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
    }
});
document.getElementById('postSlug')?.addEventListener('input', function() {
    this.dataset.manual = 'true';
});
</script>
@endpush
