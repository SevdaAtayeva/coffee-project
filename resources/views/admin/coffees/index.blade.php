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

    <h2 class="mb-4">Coffee List</h2>

    <a href="{{ route('coffees.create') }}" class="btn btn-primary mb-3">
        Add New Coffee
    </a>

    @foreach($coffees as $coffee)
        <div class="card mb-3">
            <div class="card-body">

                <h3>{{ $coffee->name }}</h3>

                <p>Price: {{ $coffee->price }} AZN </p>

                <p>{{ $coffee->description }}</p>


                <img src="{{ asset('storage/' .$coffee->image) }}" width="120" height="120" style="object-fit: cover;" >

                <a href="{{ route('coffees.show', $coffee->id) }}" class="btn btn-info">
                    View
                </a>

                <a href="{{ route('coffees.edit', $coffee->id) }}" class="btn btn-warning">
                    Edit
                </a>

                <form action="{{ route('coffees.destroy', $coffee->id) }}"
                      method="POST"
                      class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger" onclick="return confirm('Delete this coffee?')">Delete</button>
                </form>

            </div>
        </div>
    @endforeach

</div>




</body>
</html>