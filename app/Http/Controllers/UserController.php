<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DiamondPackage;

class UserController extends Controller
{
    
    public function index() {
        $packages = DiamondPackage::all();
        return view('user.Dashboard_user', compact('packages'));
    }
    
}
