<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
</head>
<body>
    <h1>Create Post</h1>
    
    <form action="{{ route('posts.store') }}" method="POST">
        @csrf
        
        <div>
            <label>Title:</label><br>
            <input type="text" name="title" required>
        </div>
        
        <div>
            <label>Body:</label><br>
            <textarea name="body" rows="5" cols="40" required></textarea>
        </div>
        
        <div>
            <button type="submit">Save</button>
            <a href="{{ route('posts.index') }}">Cancel</a>
        </div>
    </form>
</body>
</html>