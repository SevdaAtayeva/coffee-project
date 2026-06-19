<!DOCTYPE html>
<html>
<head>
    <title>About Detail</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>{{ $about->title }}</h2>

    @if($about->image)
        <img src="{{ asset('storage/' . $about->image) }}"
             width="300"
             style="object-fit:cover;">
    @endif

    <p class="mt-3">{{ $about->description }}</p>

    <a href="{{ route('abouts.index') }}" class="btn btn-secondary mt-3">
        Back
    </a>

</div>

</body>
</html>