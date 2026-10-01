<?php

namespace App\Http\Controllers\Distributor;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DistributorDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load('distributorProfile');

        return view('distributor.dashboard', compact('user'));
    }
}
