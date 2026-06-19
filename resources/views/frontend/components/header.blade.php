<header id="header">
    <div class="header-top">
        <div class="container">
            <div class="row justify-content-end">
                <div class="col-lg-8 col-sm-4 col-8 header-top-right no-padding">
                  
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row align-items-center justify-content-between d-flex">

            <div id="logo">
                <a href="{{ url('/') }}">
                    <img src="{{ asset('img/logo.png') }}" alt="logo">
                </a>
            </div>

            <nav id="nav-menu-container">
                <ul class="nav-menu">
                    <li class="menu-active"><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ route('about.front') }}">About</a></li>
                    <li><a href="{{ route('coffees.front') }}">Coffee</a></li>
                    <li><a href="{{ route('review.front') }}">Review</a></li>
                    <li><a href="{{ route('blog.front') }}">Blog</a></li>
                
                       
                        
                </ul>
            </nav>

        </div>
    </div>
</header>