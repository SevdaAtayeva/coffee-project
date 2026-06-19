@extends('layouts.frontend')

@section('content')

<section class="video-sec-area pb-100 pt-40" id="about">
    <div class="container">
        <div class="row justify-content-start align-items-center">

            <!-- LEFT IMAGE -->
            <div class="col-lg-6 video-right d-flex justify-content-center align-items-center">

              

                @if($about && $about->image)
                    <img src="{{ asset('storage/' . $about->image) }}"
                         class="img-fluid"
                         style="border-radius:10px;"
                         alt="About Image">
                @else
                    <img src="{{ asset('img/about.jpg') }}"
                         class="img-fluid"
                         style="border-radius:10px;"
                         alt="About Image">
                @endif

                <a class="play-btn" href="https://www.youtube.com/watch?v=ARA0AxrnHdM">
                    <img class="img-fluid" src="{{ asset('img/play-icon.png') }}" alt="">
                </a>

            </div>

            <!-- RIGHT CONTENT -->
            <div class="col-lg-6 video-left">

                <h6>
                    {{ $about->title ?? 'About Our Coffee Shop' }}
                </h6>

                <h1>
                    We Serve Quality <br>
                    Coffee Every Day
                </h1>

                <p>
                    <span>Fresh beans, strong aroma, perfect taste</span>
                </p>

                <p>
                    {{ $about->description ?? 'Default description...' }}
                </p>

                <img class="img-fluid mt-3" src="{{ asset('img/signature.png') }}" alt="">

            </div>

        </div>
    </div>
</section>

@endsection