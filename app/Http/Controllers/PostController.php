<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequsPost;
use App\Repositories\PostRepositoryInterface;

class PostController extends Controller
{
    protected $postRepository;

    public function __construct(PostRepositoryInterface $postRepository)
    {
        $this->postRepository = $postRepository;
    }

    public function index()
    {
        $posts = $this->postRepository->all();
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(RequsPost $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('posts', 'public');
            $validated['image'] = $path;
        }

        $this->postRepository->create($validated);

        return redirect()->route('posts.index')->with('success', 'تم الإضافة');
    }

    public function show($id)
    {
        $post = $this->postRepository->find($id);
        return view('posts.show', compact('post'));
    }

    public function edit($id)
    {
        $post = $this->postRepository->find($id);
        return view('posts.edit', compact('post'));
    }

    public function update(RequsPost $request, $id)
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('posts', 'public');
            $validated['image'] = $path;
        }

        $this->postRepository->update($id, $validated);

        return redirect()->route('posts.index')->with('success', 'تم التحديث');
    }

    public function destroy($id)
    {
        $this->postRepository->delete($id);
        return redirect()->route('posts.index')->with('success', 'تم الحذف');
    }
}
