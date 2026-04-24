<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>{{ $post->title }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; }
        .post-image { width: 100%; max-height: 300px; object-fit: cover; border-radius: 10px; margin-bottom: 15px; }
        .post-meta { color: #7f8c8d; font-size: 14px; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #eee; }
        .post-body { line-height: 1.8; font-size: 16px; color: #333; }
        .back { display: inline-block; margin-top: 20px; color: #3490dc; text-decoration: none; }
        .actions { margin-top: 20px; padding-top: 10px; border-top: 1px solid #eee; }
        .btn-edit { background: #ffc107; color: #333; padding: 8px 15px; text-decoration: none; border-radius: 5px; margin-left: 10px; }
        .btn-delete { background: #dc3545; color: white; padding: 8px 15px; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('posts.index') }}" class="back">← العودة للمقالات</a>

        @if($post->image)
            <img src="{{ asset('storage/' . $post->image) }}" class="post-image">
        @endif

        <h1>{{ $post->title }}</h1>

        <div class="post-meta">
            <span>✍️ كتب بواسطة: {{ $post->user->name ?? 'غير معروف' }}</span>
            <span> | 📅 {{ $post->created_at->format('Y-m-d') }}</span>
            <span> | 🕐 {{ $post->created_at->diffForHumans() }}</span>
        </div>

        <div class="post-body">
            {{ $post->body }}
        </div>

        <div class="actions">
            <a href="{{ route('posts.edit', $post->id) }}" class="btn-edit">✏️ تعديل المقال</a>

            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-delete" onclick="return confirm('هل أنت متأكد من الحذف؟')">🗑️ حذف المقال</button>
            </form>
        </div>
    </div>
</body>
</html>
