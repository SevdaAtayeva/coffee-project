<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h1 class="mb-4">Coffee Admin Dashboard</h1>

    <div class="row">

        <!-- Coffees -->
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body text-center">
                    <h4>Coffees</h4>
                    <h1>{{ $coffeeCount }}</h1>
                    <a href="{{ route('coffees.index') }}" class="btn btn-light mt-2">
                        Manage Coffees
                    </a>
                </div>
            </div>
        </div>

        <!-- Blogs -->
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-body text-center">
                    <h4>Blogs</h4>
                    <h1>{{ $blogCount }}</h1>
                    <a href="{{ route('blogs.index') }}" class="btn btn-light mt-2">
                        Manage Blogs
                    </a>
                </div>
            </div>
        </div>

        <!-- Abouts -->
        <div class="col-md-4">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body text-center">
                    <h4>Abouts</h4>
                    <h1>{{ $aboutCount }}</h1>
                    <a href="{{ route('abouts.index') }}" class="btn btn-dark mt-2">
                        Manage Abouts
                    </a>
                </div>
            </div>
        </div>

        <!-- Subscriptions -->
    <div class="col-md-4">
        <div class="card text-white bg-dark mb-3">
            <div class="card-body text-center">
                <h4>Subscriptions</h4>
                <h1>{{ $subscriptionCount }}</h1>
                <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-light mt-2">
                    View List
                </a>
            </div>
        </div>
    </div>



</div>

</body>
</html>