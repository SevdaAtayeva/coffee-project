<h2>Edit Coffee</h2>

<form action="{{ route('coffees.update', $coffee->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div>
        <label>Name</label>
        <input type="text" name="name" value="{{ $coffee->name }}">
    </div>

    <div>
        <label>Price</label>
        <input type="text" name="price" value="{{ $coffee->price }}">
    </div>

    <div>
        <label>Description</label>
        <textarea name="description">{{ $coffee->description }}</textarea>
    </div>

    <h4>Current Image</h4>

    @if($coffee->image)
        <img src="{{ asset('storage/' . $coffee->image) }}" 
        width="120" height="120" style="object-fit: cover;">
    @endif

    <div>
        <label>Change Image</label>
        <input type="file" name="image">
    </div>

    <button type="submit">Update</button>
</form>