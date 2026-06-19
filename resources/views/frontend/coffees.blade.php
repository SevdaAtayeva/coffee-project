@extends('layouts.frontend')

@section('content')
<div class="container mt-5">

    <h1>Our Coffees</h1>
    <div class="row">
        @foreach($coffees as $coffee)
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100">
                @if($coffee->image)
                <a href="{{ route('coffees.show', $coffee->id) }}">
                <img src="{{ asset('storage/' . $coffee->image) }}"
                 class="card-img-top" style="height:200px;object-fit:cover;" alt="{{ $coffee->name }}">
                </a>
                @endif
                <div class="card-body">
                    <h4>
                        <a href="{{ route('coffees.show', $coffee->id) }}">
                    {{ $coffee->name }}
                    </a>
</h4>
                    <p>{{ $coffee->description }}</p>
                    <h5 class="text-brown">{{ $coffee->price }} AZN</h5>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection