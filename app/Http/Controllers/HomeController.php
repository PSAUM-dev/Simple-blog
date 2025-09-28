<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;

class HomeController extends Controller
{
    public function index() {

        $posts = Post::where('name', '<>', '')
            ->with(['user', 'category'])
            ->orderBy('created_at','desc')
            ->limit(4)
            ->get();

        //dd($results);

        return view('welcome', ['posts' => $posts]);
    }
}
