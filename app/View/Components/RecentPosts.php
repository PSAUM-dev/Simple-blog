<?php

namespace App\View\Components;

use App\Models\Post;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class RecentPosts extends Component
{
    /**
     * Create a new component instance.
     */
    public $posts;

    public function __construct()
    {
        $this->posts = Post::orderBy("created_at","desc")
            ->limit(3)
            ->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.recent-posts');
    }
}
