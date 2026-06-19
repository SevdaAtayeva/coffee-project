<!-- start footer Area -->
<footer class="footer-area section-gap">
	<div class="container">
		<div class="row">
			<div class="col-lg-5 col-md-6 col-sm-6">
				<div class="single-footer-widget">
					<h6>{{ $about->title ?? 'About us' }}</h6>

					<p>
						{{ $about->description ?? 'Information about the coffee shop...' }}
					</p>

					<p class="footer-text">
						<!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
						Copyright &copy;
						<script>document.write(new Date().getFullYear());</script> All rights reserved | This template
						is made with <i class="fa fa-heart-o" aria-hidden="true"></i> by <a href="https://colorlib.com"
							target="_blank">Colorlib</a>
						<!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
					</p>
				</div>
			</div>
			<div class="col-lg-5  col-md-6 col-sm-6">
				<div class="single-footer-widget">
					<h6>Newsletter</h6>
					<p>Stay update with our latest</p>
				@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<form action="{{ route('subscribe.store') }}" method="POST">
    @csrf

    <input
        class="form-control"
        type="email"
        name="email"
        placeholder="Enter Email"
        required>

    <button class="click-btn btn btn-default">
        <i class="fa fa-long-arrow-right"></i>
    </button>
</form>
			</div>
			<div class="col-lg-2 col-md-6 col-sm-6 social-widget">
				<div class="single-footer-widget">
					<h6>Follow Us</h6>
					<p>Let us be social</p>
					<div class="footer-social d-flex align-items-center">
						<a href="https://facebook.com" target="_blank"><i class="fa fa-facebook"></i></a>
						<a href="https://twitter.com" target="_blank"><i class="fa fa-twitter"></i></a>
						<a href="https://instagram.com" target="_blank"><i class="fa fa-dribbble"></i></a>
					</div>
				</div>
			</div>
		</div>
	</div>
</footer>
<!-- End footer Area -->