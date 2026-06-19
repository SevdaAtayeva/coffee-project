<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription;

class SubscriptionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $exists = Subscription::where('email', $request->email)->first();

        if ($exists) {
            return back()->with('error', 'You are already subscribed.');
        }

        Subscription::create([
            'email' => $request->email
        ]);

        return back()->with('success', 'Successfully subscribed.');
    }
}