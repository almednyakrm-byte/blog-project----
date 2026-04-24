<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    // عرض جميع المقالات
    public function index()
    {

        // $posts = Post::with('user')->latest()->get();


    return PostResource::collection(Post::all());


        // return response()->json([
        //     'success' => true,
        //     'data' => $posts,
        //     'message' => 'تم جلب المقالات بنجاح'
        // ]);
    }

    // عرض مقال واحد
    public function show($id)
    {
        $post = Post::with('user')->find($id);

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'المقال غير موجود'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $post
        ]);
    }

    // إضافة مقال جديد
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|min:3|max:255',
            'body' => 'required|min:10',

        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $post = Post::create([
            'title' => $request->title,
            'body' => $request->body,
            'user_id' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'data' => $post,
            'message' => 'تم إضافة المقال بنجاح'
        ], 201);
    }

    // تحديث مقال
    public function update(Request $request, $id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'المقال غير موجود'
            ], 404);
        }

        if ($post->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'غير مسموح لك بتعديل هذا المقال'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|min:3|max:255',
            'body' => 'required|min:10',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $post->update([
            'title' => $request->title,
            'body' => $request->body,

        ]);

        return response()->json([
            'success' => true,
            'data' => $post,
            'message' => 'تم تحديث المقال بنجاح'
        ]);
    }

    // حذف مقال
    public function destroy($id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'المقال غير موجود'
            ], 404);
        }

        if ($post->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'غير مسموح لك بحذف هذا المقال'
            ], 403);
        }

        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف المقال بنجاح'
        ]);
    }
}
