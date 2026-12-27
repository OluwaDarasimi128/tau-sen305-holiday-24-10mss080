@extends('layouts.app')

@section('title', $post->title . ' | Campus Journal')

@section('content')
<article class="article">
    <a href="{{ route('home') }}" class="back-link">← Back to stories</a>
    <div class="article-header">
        <span class="category-tag">{{ $post->category->name }}</span>
        <h1>{{ $post->title }}</h1>
        <p class="muted">By {{ $post->user->name }} · {{ $post->published_at->format('F j, Y') }}</p>
    </div>
    <div class="article-body">{{ $post->body }}</div>
</article>
<section class="article comments-section" aria-labelledby="comments">
    <h2 id="comments">Conversation <span class="muted">({{ $post->comments->count() }})</span></h2>
    @auth
        <form method="POST" action="{{ route('comments.store', $post->slug) }}" class="mb-4">
            @csrf
            <label class="form-label" for="comment_body">Add your comment</label>
            <textarea class="form-control mb-2" id="comment_body" name="body" rows="3" maxlength="2000" required placeholder="Share your thoughts...">{{ old('body') }}</textarea>
            @error('body') <p class="text-danger small">{{ $message }}</p> @enderror
            <button class="btn btn-dark">Post comment</button>
        </form>
    @else
        <p><a href="{{ route('login') }}">Sign in</a> to leave a comment.</p>
    @endauth
    @forelse ($post->comments as $comment)
        <div class="comment">
            <div class="avatar" aria-hidden="true">{{ Str::upper(Str::substr($comment->user->name, 0, 1)) }}</div>
            <div class="comment-content">
                <strong>{{ $comment->user->name }}</strong><span class="muted"> · {{ $comment->created_at->format('M d, Y') }}</span>
                <p>{{ $comment->body }}</p>
                @can('delete', $comment)
                    <form method="POST" action="{{ route('comments.destroy', $comment) }}" onsubmit="return confirm('Delete your comment?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-secondary btn-sm">Delete</button>
                    </form>
                @endcan
            </div>
        </div>
    @empty
        <p class="muted">No comments yet. Start the conversation.</p>
    @endforelse
</section>
@endsection
