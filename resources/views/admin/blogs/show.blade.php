<!DOCTYPE html>
<html>
<head>
    <title>Blog Detail</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>{{ $blog->title }}</h2>

    @if($blog->image)
        <img src="{{ asset('storage/' . $blog->image) }}"
             style="width:300px; object-fit:cover;">
    @endif

    <p class="mt-3">{{ $blog->content }}</p>

    <a href="{{ route('blogs.index') }}" class="btn btn-secondary mt-3">
        Back
    </a>

</div>

</body>
</html>