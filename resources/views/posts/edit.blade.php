<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل المقال</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; }
        h1 { color: #ffc107; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #ffc107; color: #333; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        .current-image { max-width: 200px; margin: 10px 0; display: block; border-radius: 5px; }
        .error { color: red; font-size: 14px; margin-top: 5px; }
        .back { display: inline-block; margin-top: 20px; color: #3490dc; }
    </style>
</head>
<body>
    <div class="container">
        <h1>✏️ تعديل المقال</h1>

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <div class="error">{{ $error }}</div>
            @endforeach
        @endif

        <form method="POST" action="{{ route('posts.update', $post->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>العنوان:</label>
                <input type="text" name="title" value="{{ old('title', $post->title) }}">
                @error('title') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>المحتوى:</label>
                <textarea name="body" rows="8">{{ old('body', $post->body) }}</textarea>
                @error('body') <div class="error">{{ $message }}</div> @enderror
            </div>

            @if($post->image)
                <div class="form-group">
                    <label>الصورة الحالية:</label>
                    <img src="{{ asset('storage/' . $post->image) }}" class="current-image">
                </div>
            @endif

            <div class="form-group">
                <label>تغيير الصورة:</label>
                <input type="file" name="image" accept="image/*">
                @error('image') <div class="error">{{ $message }}</div> @enderror
            </div>

            <button type="submit">💾 تحديث المقال</button>
        </form>

        <a href="{{ route('posts.index') }}" class="back">← العودة للمقالات</a>
    </div>
</body>
</html>
