<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChirpController extends Controller
{ //Create a new controller called ChirpController using the command: php artisan make:controller ChirpController
    public function index()
    {
        $chirps = [ //Example chirps data to be displayed on the home page. In a real application, this data would likely come from a database.
            [
                'author' => 'Jane Doe',
                'message' => 'Just deployed my first Laravel app! 🚀',
                'time' => '5 minutes ago'   
            ],
            [
                'author' => 'John Smith',
                'message' => 'Laravel makes web development fun again!',
                'time' => '1 hour ago'
            ],
            [
                'author' => 'Alice Johnson',
                'message' => 'Working on something cool with Chirper...',
                'time' => '3 hours ago'
            ]
        ];

        return view('home', ['chirps' => $chirps]);
    }
}
