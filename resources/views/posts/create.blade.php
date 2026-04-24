<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة مقال جديد</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; }
        h1 { color: #3490dc; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea, select { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #3490dc; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        .error { color: red; font-size: 14px; margin-top: 5px; }
        .back { display: inline-block; margin-top: 20px; color: #3490dc; }
        .preview-img { max-width: 200px; margin-top: 10px; display: none; }
    </style>
</head>
<body>
    <div class="container">
        <h1>➕ إضافة مقال جديد</h1>

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <div class="error">{{ $error }}</div>
            @endforeach
        @endif

        <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>العنوان:</label>
                <input type="text" name="title" value="{{ old('title') }}">
                @error('title') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>المحتوى:</label>
                <textarea name="body" rows="8">{{ old('body') }}</textarea>
                @error('body') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>صورة المقال:</label>
                <input type="file" name="image" id="image" accept="image/*" onchange="previewImage(event)">
                <img id="preview" class="preview-img">
                @error('image') <div class="error">{{ $message }}</div> @enderror
            </div>

            <button type="submit">💾 نشر المقال</button>
        </form>

        <a href="{{ route('posts.index') }}" class="back">← العودة للمقالات</a>
    </div>

    <script>
        function previewImage(event) {
            const preview = document.getElementById('preview');
            preview.style.display = 'block';
            preview.src = URL.createObjectURL(event.target.files[0]);
        }
    </script>
</body>
</html>
