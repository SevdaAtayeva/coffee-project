@extends('layouts.frontend')

@section('content')

<!-- start banner Area -->
			<section class="banner-area" id="home">	
				<div class="container">
					<div class="row fullscreen d-flex align-items-center justify-content-start">
						<div class="banner-content col-lg-7">
							
							<h1>
								Start your day with <br>
								a black Coffee				
							</h1>
							<a href="{{ route('coffees.front') }}" 
							class="primary-btn text-uppercase">View Coffees</a>
						</div>											
					</div>
				</div>
			</section>
			<!-- End banner Area -->	

			<!-- Start video-sec Area -->
			<section class="video-sec-area pb-100 pt-40" id="about">
    <div class="container">
        <div class="row justify-content-start align-items-center">

            <!-- LEFT SIDE IMAGE -->
            <div class="col-lg-6 ">

               

                @if($about && $about->image)
                    <img src="{{ asset('storage/' . $about->image) }}"
                         class="img-fluid"
                         style="border-radius:10px;"
                         alt="About">
                @else
                    <img src="{{ asset('img/about.jpg') }}"
                         class="img-fluid"
                         style="border-radius:10px;"
                         alt="About">
                @endif

                
            </div>

            <!-- RIGHT SIDE TEXT -->
            <div class="col-lg-6 video-left">

                <h6>About Our Coffee Shop</h6>

                <h1>
                    {{ $about->title ?? 'We Serve Quality Coffee Every Day' }}
                </h1>

                <p>
                    <span>We are here to deliver excellence and taste</span>
                </p>

                <p>
                    {{ $about->description ?? 'Default description text...' }}
                </p>

            </div>

        </div>
    </div>
</section>
			<!-- End video-sec Area -->
			
			<!-- Start menu Area -->
			<section class="menu-area section-gap" id="coffee">
				<div class="container">
					<div class="row d-flex justify-content-center">
						<div class="menu-content pb-60 col-lg-10">
							<div class="title text-center">
								<h1 class="mb-10">What kind of Coffee we serve for you</h1>
								<p>Who are in extremely love with eco friendly system.</p>
							</div>
						</div>
					</div>						
					<div class="row">
						@foreach ($coffees as $coffee )
						<div class="col-lg-4 col-md-6 mb-4">

    <div class="card shadow-sm h-100 coffee-card">

        @if($coffee->image)
		 <a href="{{ route('coffees.show', $coffee->id) }}">
        <img src="{{ asset('storage/' . $coffee->image) }}"
		
             class="card-img-top coffee-img"
             alt="{{ $coffee->name }}">
			 </a>
        @endif

        <div class="card-body d-flex flex-column">

            <h4>{{ $coffee->name }}</h4>

            <p class="flex-grow-1">
                {{ Str::limit($coffee->description, 100) }}
            </p>

           <h6 class="price mt-auto coffee-price">
    {{ $coffee->price }} AZN
</h6>

        </div>
    </div>

</div>
						@endforeach
						
				</div>	
			</section>
			<!-- End menu Area -->
			
			<!-- Start gallery Area -->
			<section class="gallery-area section-gap" id="gallery">
				<div class="container">
					<div class="row d-flex justify-content-center">
						<div class="menu-content pb-60 col-lg-10">
							<div class="title text-center">
								<h1 class="mb-10">What kind of Coffee we serve for you</h1>
								<p>Who are in extremely love with eco friendly system.</p>
							</div>
						</div>
					</div>						
					<div class="row">
						<div class="col-lg-4">
							<a href="img/g1.jpg" class="img-pop-home">
								<img class="img-fluid" src="img/g1.jpg" alt="">
							</a>	
							<a href="img/g2.jpg" class="img-pop-home">
								<img class="img-fluid" src="img/g2.jpg" alt="">
							</a>	
						</div>
						<div class="col-lg-8">
							<a href="img/g3.jpg" class="img-pop-home">
								<img class="img-fluid" src="img/g3.jpg" alt="">
							</a>	
							<div class="row">
								<div class="col-lg-6">
									<a href="img/g4.jpg" class="img-pop-home">
										<img class="img-fluid" src="img/g4.jpg" alt="">
									</a>	
								</div>
								<div class="col-lg-6">
									<a href="img/g5.jpg" class="img-pop-home">
										<img class="img-fluid" src="img/g5.jpg" alt="">
									</a>	
								</div>
							</div>
						</div>
					</div>
				</div>	
			</section>
			<!-- End gallery Area -->
			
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

			
			<!-- Start blog Area -->
			<section class="blog-area section-gap" id="blog">
				<div class="container">
					<div class="row d-flex justify-content-center">
						<div class="menu-content pb-60 col-lg-10">
							<div class="title text-center">
							
								<h1 class="mb-10">Latest Blog Posts</h1>
<p>Read our latest coffee stories.</p>

<div class="row">
@foreach($blogs as $blog)

    <div class="col-lg-6 col-md-6 single-blog">
       @if($blog->image)
    <img src="{{ asset('storage/' . $blog->image) }}"
         width="100%"
         height="400"
         style="object-fit: cover; margin-bottom: 20px;">
@endif

        <a href="{{ route('blog.show', $blog->id) }}">
            <h4>{{ $blog->title }}</h4>
        </a>

        <p>{{ Str::limit($blog->content, 100) }}</p>
    </div>

@endforeach
</div>
										
					</div>
				</div>	
			</section>
			<!-- End blog Area -->
			

@endsection
<style>
.coffee-img {
    height: 220px;
    width: 100%;
    object-fit: cover;
}

.coffee-card {
    height: 100%;
    transition: 0.3s;
}

.coffee-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}
.coffee-price {
    color: #6f4e37; /* coffee brown */
    font-weight: bold;
}
</style>