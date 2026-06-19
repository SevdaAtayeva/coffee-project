@extends('admin.layouts.app')

@section('title', 'Posts')
@section('page-title', 'Posts')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>All Posts</h2>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary btn-sm">+ Add Post</a>
    </div>
    @if($posts->count())
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Category</th>
                <th>Author</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($posts as $post)
            <tr>
                <td>{{ $post->id }}</td>
                <td>{{ Str::limit($post->title, 45) }}</td>
                <td>{{ $post->category->name ?? '—' }}</td>
                <td>{{ $post->user->name ?? '—' }}</td>
                <td>
                    <span class="badge {{ $post->status === 'published' ? 'badge-success' : 'badge-warning' }}">
                        {{ ucfirst($post->status) }}
                    </span>
                </td>
                <td>{{ $post->created_at->format('d M Y') }}</td>
                <td>
                    <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-secondary btn-sm">Edit</a>
                    <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" style="display:inline" onsubmit="return confirm('Delete this post?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div style="padding: 1rem 1.25rem">{{ $posts->links() }}</div>
    @else
    <div class="empty-state"><p>No posts found.</p></div>
    @endif
</div>
@endsection