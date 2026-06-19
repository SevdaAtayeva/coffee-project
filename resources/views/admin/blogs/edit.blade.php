<h2>Edit Blog</h2>

<form action="{{ route('blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div>
        <label>Title</label>
        <input type="text" name="title" value="{{ $blog->title }}">
    </div>


    <div>
        <label>Content</label>
        <textarea name="content">{{ $blog->content }}</textarea>
    </div>

    <h4>Current Image</h4>

    @if($blog->image)
        <img src="{{ asset('storage/' . $blog->image) }}" 
        width="120" height="120" style="object-fit: cover;">
    @endif

    <div>
        <label>Change Image</label>
        <input type="file" name="image">
    </div>

    <button type="submit">Update</button>
</form>