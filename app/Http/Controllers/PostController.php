<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $categoryID = request("category_id");

        $posts = Post::when($categoryID ?? null, fn($query) => $query->where("category_id", $categoryID))
            ->orderBy("created_at","desc")
            ->paginate(4)
            ->withQueryString();

        return view("post.index", ['posts' => $posts]);


        
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view('post.show', ['post'=> $post]);
    }
}
