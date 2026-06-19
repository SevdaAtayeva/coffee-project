<!DOCTYPE html>
<html>
<head>
    <title>Coffee App</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    @if(session('success'))
    <div class="alert alert-success">
{{ session('success') }}    
    </div>
    @endif

    <h2 class="mb-4">Blog List</h2>

    <a href="{{ route('blogs.create') }}" class="btn btn-primary mb-3">
        Add New blog
    </a>

    @foreach($blogs as $blog)
        <div class="card mb-3">
            <div class="card-body">

                <h3>{{ $blog->title }}</h3>

                <p>{{ $blog->content }} </p>

               


                <img src="{{ asset('storage/' .$blog->image) }}" width="120" height="120" style="object-fit: cover;" >

                <a href="{{ route('blogs.show', $blog->id) }}" class="btn btn-info">
                    View
                </a>

                <a href="{{ route('blogs.edit', $blog->id) }}" class="btn btn-warning">
                    Edit
                </a>

                <form action="{{ route('blogs.destroy', $blog->id) }}"
                      method="POST"
                      class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger" onclick="return confirm('Delete this blog?')">Delete</button>
                </form>

            </div>
        </div>
    @endforeach

</div>




</body>
</html>