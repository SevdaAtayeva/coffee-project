@extends('layouts.frontend')

@section('content')

<!-- Start Review Banner -->
<section class="banner-area" id="review">
    <div class="container">
        <div class="row fullscreen d-flex align-items-center justify-content-start">

            <div class="banner-content col-lg-7">

                <h6 style="color:#fff;">
                    Customer Reviews
                </h6>

                <h1 style="color:#fff;">
                    What Our <br>
                    Customers Say
                </h1>

                <p style="color:#fff;">
                    Real feedback from people who love our coffee experience.
                </p>

            </div>

        </div>
    </div>
</section>
<!-- End Review Banner -->


<!-- Start Reviews -->
<section class="review-area section-gap" style="background:#fff;">
    <div class="container">

        <div class="row d-flex justify-content-center">
            <div class="menu-content pb-60 col-lg-8">
                <div class="title text-center">

                    <h1 class="mb-10" style="color:#222;">
                        Customer Reviews
                    </h1>

                    <p style="color:#555;">
                        Honest opinions from our coffee lovers
                    </p>

                </div>
            </div>
        </div>

        <div class="row">

            <!-- Review 1 -->
            <div class="col-lg-6 mb-4">
                <div class="single-review p-4 shadow-sm">

                    <img src="{{ asset('img/r1.png') }}" width="60" class="mb-3">

                    <div class="d-flex justify-content-between align-items-center">
                        <h4 style="color:#222;">John Doe</h4>

                        <div style="color:#f4b400;">
                            ★ ★ ★ ★ ☆
                        </div>
                    </div>

                    <p style="color:#555;" class="mt-3">
                        The coffee here is absolutely amazing. Fresh beans and perfect aroma every time.
                    </p>

                </div>
            </div>

            <!-- Review 2 -->
            <div class="col-lg-6 mb-4">
                <div class="single-review p-4 shadow-sm">

                    <img src="{{ asset('img/r2.png') }}" width="60" class="mb-3">

                    <div class="d-flex justify-content-between align-items-center">
                        <h4 style="color:#222;">Sarah Smith</h4>

                        <div style="color:#f4b400;">
                            ★ ★ ★ ★ ★
                        </div>
                    </div>

                    <p style="color:#555;" class="mt-3">
                        Cozy place, friendly staff, and the best cappuccino I’ve ever had.
                    </p>

                </div>
            </div>

            <!-- Review 3 -->
            <div class="col-lg-6 mb-4">
                <div class="single-review p-4 shadow-sm">

                    <img src="{{ asset('img/r1.png') }}" width="60" class="mb-3">

                    <div class="d-flex justify-content-between align-items-center">
                        <h4 style="color:#222;">Michael Lee</h4>

                        <div style="color:#f4b400;">
                            ★ ★ ★ ☆ ☆
                        </div>
                    </div>

                    <p style="color:#555;" class="mt-3">
                        Good coffee, nice atmosphere, but sometimes a bit crowded.
                    </p>

                </div>
            </div>

            <!-- Review 4 -->
            <div class="col-lg-6 mb-4">
                <div class="single-review p-4 shadow-sm">

                    <img src="{{ asset('img/r2.png') }}" width="60" class="mb-3">

                    <div class="d-flex justify-content-between align-items-center">
                        <h4 style="color:#222;">Emma Wilson</h4>

                        <div style="color:#f4b400;">
                            ★ ★ ★ ★ ★
                        </div>
                    </div>

                    <p style="color:#555;" class="mt-3">
                        Perfect place to relax and enjoy quality coffee with friends.
                    </p>

                </div>
            </div>

        </div>
    </div>
</section>

@endsection


<style>
.single-review {
    border-radius: 10px;
    background: #11084011;
    transition: 0.3s;
}

.single-review:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}
</style>