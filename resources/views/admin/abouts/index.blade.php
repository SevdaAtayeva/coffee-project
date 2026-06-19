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

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Abouts List</h2>

        <a href="{{ route('abouts.create') }}" class="btn btn-primary">
            + Add About
        </a>
    </div>

    @foreach ($abouts as $about)

    <div class="card mb-3 shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">

            <!-- LEFT SIDE -->
            <div class="d-flex align-items-center gap-3">

                <img src="{{ asset('storage/' .$about->image) }}"
                     width="80"
                     height="80"
                     style="object-fit: cover; border-radius: 8px;">

                <div>
                    <h5 class="mb-1">{{ $about->title }}</h5>
                    <p class="mb-0 text-muted">
                        {{ Str::limit($about->description, 80) }}
                    </p>
                </div>

            </div>

            <!-- RIGHT SIDE BUTTONS -->
            <div class="d-flex gap-2">

                <a href="{{ route('abouts.show', $about->id) }}"
                   class="btn btn-sm btn-info">
                    View
                </a>

                <a href="{{ route('abouts.edit', $about->id) }}"
                   class="btn btn-sm btn-warning">
                    Edit
                </a>

                <form action="{{ route('abouts.destroy', $about->id) }}"
                      method="POST">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-sm btn-danger"
                            onclick="return confirm('Delete this about?')">
                        Delete
                    </button>
                </form>

            </div>

        </div>
    </div>

    @endforeach

</div>

</body>
</html>