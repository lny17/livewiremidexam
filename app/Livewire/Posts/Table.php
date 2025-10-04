<?php

namespace App\Livewire\Posts;

use Livewire\Component;
use App\Models\Post;

class Table extends Component
{
    public $posts;

    protected $listeners = ['postUpdated' => 'loadPosts'];

    public function mount()
    {
        $this->loadPosts();
    }

    public function loadPosts()
    {
        $this->posts = Post::all();
    }

    public function render()
    {
        return view('livewire.posts.table');
    }
}
