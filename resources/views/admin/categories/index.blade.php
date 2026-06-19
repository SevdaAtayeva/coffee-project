@extends('admin.layouts.app')

@section('title', 'Categories')
@section('page-title', 'Categories')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>All Categories</h2>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm">+ Add Category</a>
    </div>
    @if($categories->count())
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>name</th>
                <th>Slug</th>
                <th>Description</th>
                <th>Posts</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>{{ $category->name }}</td>
                <td><code style="background:#f1f5f9;padding:.1rem .4rem;border-radius:4px;font-size:.8rem">{{ $category->slug }}</code></td>
                <td>{{ $category->description }}</td>
                <td><span class="badge badge-info">0</span></td>
                <td>{{ $category->created_at->format('d M Y') }}</td>
                <td>
                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-secondary btn-sm">Edit</a>
                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" style="display:inline" onsubmit="return confirm('Delete this category?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div style="padding: 1rem 1.25rem">{{ $categories->links() }}</div>
    @else
    <div class="empty-state"><p>No categories found.</p></div>
    @endif
</div>
@endsection
