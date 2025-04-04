<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function welcome()
    {

        //$NewArrivals=Product::all();//Personaliser la data
        $NewArrivals = Product::where('status_id', '=', 1)
            ->orderBy('id', 'DESC')
            ->limit(8)
            ->get();

        $TopSellingProducts = Product::where('status_id', '=', 1)
            ->limit(4)
            ->get();


        return view('welcome', compact('NewArrivals', 'TopSellingProducts'));
    }

    public function login()
    {

        return view('login');
    }

    public function inscription()
    {

        return view('inscription');
    }

    
    public function profile()
    {
        return view('profile');
    }
}
