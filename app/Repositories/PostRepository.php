<?php

namespace App\Repositories;

use App\Models\Post;
use App\Repositories\PostRepositoryInterface;

class PostRepository implements PostRepositoryInterface
{
    public function all()
    {
        // return Post::all();
        return   Post::with('user')->where('user_id', auth()->id())->latest()->get();
    }

    public function find($id)
    {
        return Post::with('user')->where('user_id', auth()->id())->findOrFail($id);
    }

    public function create(array $data)
    {
        // return Post::create($data);
        $data['user_id'] = auth()->id();
        return Post::create($data);
    }

    public function update($id, array $data)
    {
        $post = Post::findOrFail($id);
        $post->update($data);
        return $post;
    }

    public function delete($id)
    {
        $post = $this->find($id);
        return $post->delete();
    }
}
