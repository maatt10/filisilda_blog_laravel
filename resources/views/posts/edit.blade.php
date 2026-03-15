<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
</head>
<body>
    <h1>Edit Post</h1>
    
    <form action="{{ route('posts.update', $post->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div>
            <label>Title:</label><br>
            <input type="text" name="title" value="{{ $post->title }}" required>
        </div>
        
        <div>
            <label>Body:</label><br>
            <textarea name="body" rows="5" cols="40" required>{{ $post->body }}</textarea>
        </div>
        
        <div>
            <button type="submit">Update</button>
            <a href="{{ route('posts.index') }}">Cancel</a>
        </div>
    </form>
</body>
</html>