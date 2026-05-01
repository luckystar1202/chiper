<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ChirpController extends Controller
{
   // Cari fungsi index() di dalam ChirpController.php dan isi seperti ini:
public function index(): View
{
    $chirps = [
        [
            'author' => 'Jane Doe',
            'message' => 'Just deployed my first Laravel app! 🚀',
            'time' => '5 minutes ago',
        ],
        [
            'author' => 'John Smith',
            'message' => 'Laravel makes web development fun again!',
            'time' => '1 hour ago',
        ],
    ];

    return view('welcome', ['chirps' => $chirps]);
}
}