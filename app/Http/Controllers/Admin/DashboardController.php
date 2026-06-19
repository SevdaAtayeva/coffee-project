<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coffee;
use App\Models\About;
use App\Models\Blog;
use App\Models\Subscription;

class DashboardController extends Controller
{
    public function index()
    {
        $coffeeCount = Coffee::count();
        $blogCount = Blog::count();
        $aboutCount = About::count();
        $subscriptionCount = Subscription::count();

        return view('admin.dashboard', compact(
            'coffeeCount',
            'blogCount',
            'aboutCount',
            'subscriptionCount'
        ));
    }
}