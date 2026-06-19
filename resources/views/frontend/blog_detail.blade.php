@extends('layouts.frontend')

@section('content')

<!-- Blog Header -->
<section class="banner-area">
    <div class="container">
        <div class="row fullscreen d-flex align-items-center justify-content-center">
            <div class="col-lg-8 text-center text-white">

                <h1 class="text-white">
                    {{ $blog->title }}
                </h1>

                <p class="text-white mt-3">
                    Published at: {{ $blog->created_at->format('d M Y') }}
                </p>

            </div>
        </div>
    </div>
</section>

<!-- Blog Content -->
<section class="section-gap">
    <div class="container">
        <div class="row justify-content-center">

            <div class="col-lg-8">

                @if($blog->image)
                    <img src="{{ asset('storage/' . $blog->image) }}"
                         class="img-fluid mb-4 rounded"
                         style="height:400px; width:100%; object-fit:cover;">
                @endif

                <div class="blog-content">
                    {!! nl2br(e($blog->content)) !!}
                </div>

                <hr>

                <a href="{{ url()->previous() }}" class="btn btn-dark mt-3">
                    ← Back
                </a>

            </div>

        </div>
    </div>
</section>

@endsection