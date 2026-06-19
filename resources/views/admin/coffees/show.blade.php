@extends('layouts.frontend')
@section('content')
<div class="container mt-5">
    <h1>{{ $coffee->name }}</h1>
    @if($coffee->image)
    <img src="{{ asset('storage/' .$coffee->image) }}"
    class="img-fluid mb-3"
    style="max-height:400px">
    @endif
    <h3>{{ $coffee->price }} AZN </h3>
    <p>{{ $coffee->description }}</p>
    <a href="{{ route('home') }}"class="btn btn-primary">
        Back
    </a>
</div>
@endsection
