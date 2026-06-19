@extends('layouts.frontend')

@section('content')

<section class="blog-area section-gap">
    <div class="container">

        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h1>Our Latest Blog Posts</h1>
                <p>Discover coffee stories, tips and culture</p>
            </div>
        </div>

        <div class="row">

            @foreach($blogs as $blog)
            <div class="col-lg-4 col-md-6 mb-4">

                <div class="card h-100 shadow-sm">

                    @if($blog->image)
                        <img src="{{ asset('storage/' . $blog->image) }}" class="card-img-top" alt="">
                    @else
                        <img src="{{ asset('img/blog.jpg') }}" class="card-img-top" alt="">
                    @endif

                    <div class="card-body">
                        <h5 class="card-title">{{ $blog->title }}</h5>

                        <p class="card-text">
                            {{ Str::limit($blog->content, 100) }}
                        </p>

                        <a href="#" class="btn btn-dark btn-sm">
                            Read More
                        </a>
                    </div>

                </div>

            </div>
            @endforeach

        </div>

    </div>
</section>

@endsection