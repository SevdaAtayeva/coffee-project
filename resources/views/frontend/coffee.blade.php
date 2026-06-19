@extends('layouts.frontend')

@section('content')
<div class="container mt-5">

    <div class="card">
        <img src="{{ asset('storage/' . $coffee->image) }}" style="width:100%; height:400px; object-fit:cover;">

        <div class="card-body">
            <h2>{{ $coffee->name }}</h2>
            <p>{{ $coffee->description }}</p>
            <h4>{{ $coffee->price }} AZN</h4>
        </div>
    </div>

</div>
@endsection