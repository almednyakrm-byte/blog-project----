<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مدونتي - جميع المقالات</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Tahoma', Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }

        /* header */
        .header { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; }
        .header h1 { color: #3490dc; }
        .btn-add { background: #3490dc; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
        .btn-add:hover { background: #2779bd; }

        /* alerts */
        .alert { padding: 12px 20px; border-radius: 5px; margin-bottom: 20px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }

        /* user info */
        .user-info { background: #e8f0fe; padding: 10px 15px; border-radius: 5px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .logout-btn { background: #dc3545; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; font-size: 14px; }

        /* posts grid */
        .posts-grid { display: grid; gap: 20px; }
        .post-card { background: white; border-radius: 10px; padding: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); transition: transform 0.2s; }
        .post-card:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
        .post-image { width: 100%; max-height: 200px; object-fit: cover; border-radius: 5px; margin-bottom: 10px; }
        .post-title { font-size: 22px; margin-bottom: 10px; }
        .post-title a { color: #2c3e50; text-decoration: none; }
        .post-meta { color: #7f8c8d; font-size: 14px; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #eee; }
        .post-excerpt { color: #555; line-height: 1.6; margin-bottom: 15px; }
        .post-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 15px; padding-top: 10px; border-top: 1px solid #eee; }
        .btn-read { background: #3490dc; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-size: 14px; }
        .btn-edit { background: #ffc107; color: #333; padding: 5px 10px; text-decoration: none; border-radius: 3px; font-size: 12px; margin-left: 5px; }
        .btn-delete { background: #dc3545; color: white; padding: 5px 10px; border: none; border-radius: 3px; cursor: pointer; font-size: 12px; }
        .no-posts { text-align: center; padding: 50px; background: white; border-radius: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📝 مدونتي</h1>
            <a href="{{ route('posts.create') }}" class="btn-add">+ مقال جديد</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="user-info">
            <span>👤 مرحباً {{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">🚪 تسجيل خروج</button>
            </form>
        </div>

        @forelse($posts as $post)
            <div class="posts-grid">
                <div class="post-card">
                    @if($post->image)
                        <img src="{{ asset('storage/' . $post->image) }}" class="post-image">
                    @endif

                    <h2 class="post-title">
                        <a href="{{ route('posts.show', $post->id) }}">{{ $post->title }}</a>
                    </h2>

                    <div class="post-meta">
                        <span>✍️ {{ $post->user->name ?? 'غير معروف' }}</span>
                        <span>📅 {{ $post->created_at->format('Y-m-d') }}</span>
                    </div>

                    <div class="post-excerpt">{{ Str::limit($post->body, 150) }}</div>

                    <div class="post-footer">
                        <a href="{{ route('posts.show', $post->id) }}" class="btn-read">اقرأ المزيد ←</a>
                        <div>
                            <a href="{{ route('posts.edit', $post->id) }}" class="btn-edit">✏️ تعديل</a>
                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete" onclick="return confirm('هل أنت متأكد؟')">🗑️ حذف</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="no-posts">
                <p>📭 لا توجد مقالات حالياً</p>
                <a href="{{ route('posts.create') }}" class="btn-add">كن أول من يكتب مقالاً</a>
            </div>
        @endforelse
    </div>
</body>
</html>
