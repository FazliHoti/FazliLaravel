<?php

namespace App\Http\Controllers;

class UsersController extends Controller
{
    public function index()
    {
        $json = file_get_contents('https://jsonplaceholder.typicode.com/users');
        $collection = json_decode($json, true);

        return view('users', compact('collection'));
    }
}
