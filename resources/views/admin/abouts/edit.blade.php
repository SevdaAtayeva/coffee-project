<h2>Edit About</h2>

<form action="{{ route('abouts.update', $about->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div>
        <label>Title</label>
        <input type="text" name="title" value="{{ $about->title }}">
    </div>


    <div>
        <label>Description</label>
        <textarea name="description">{{ $about->description }}</textarea>
    </div>

    <h4>Current Image</h4>

    @if($about->image)
        <img src="{{ asset('storage/' . $about->image) }}" 
        width="120" height="120" style="object-fit: cover;">
    @endif

    <div>
        <label>Change Image</label>
        <input type="file" name="image">
    </div>

    <button type="submit">Update</button>
</form>