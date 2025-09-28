<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Auth;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::orderBy("created_at","desc")->paginate(10);
        return view("admin.posts.index", ['posts' => $posts]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $postsCategories = Category::all('id','name');
        return view("admin.posts.create", ['categories' => $postsCategories]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $articleData = [...$request->all(), 'user_id' => Auth::user()->id];
        
        if (!isset($articleData['category_id'])) {
            return redirect()->back()->with('error','notset.category');
        }

        $newPost = Post::create($articleData);
        return redirect()->back()->with(['success' => 'new.post', 'post' => $newPost]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view("admin.posts.show", $post);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view("admin.posts.edit", $post);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        dd($post->delete());
        return redirect()->back()->with("success","success.delete");
    }

    public function destroyMultiple(Request $request) {
        
        $postIDs = $request->input("ids");


        if (!$postIDs) {
            return back()->with('error', 'nopost.selected');
        }

        Post::whereIn('id', $postIDs)->delete();

        return back()->with('success', 'multiplepost.deleted');

    }
}
