<?php

namespace App\Http\Controllers;

class ProductsController extends Controller
{
    public function index()
    {
        $json = file_get_contents('https://fakestoreapi.com/products');
        $collection = json_decode($json, true);

        return view('products', compact('collection'));
    }
}
