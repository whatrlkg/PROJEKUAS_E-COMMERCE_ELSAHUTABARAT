<?php
namespace App\Controllers;
use App\Models\ProductModel;
class Home extends BaseController
{
    public function index()
    {
        $best = (new ProductModel())->orderBy('sold', 'DESC')->findAll(9);
        return view('home', ['best' => $best]);
    }
}
