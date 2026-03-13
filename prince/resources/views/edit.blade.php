<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Edit Assignment</title>
        @vite (['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="container">
            <h1>EDIT ASSIGNMENT</h1>
            <form action="/assignment/{{ $tracker->id }}" method="POST">
                @csrf
                @method('PUT')
                <div>
                    <label>Name</label>
                    <input type="text" name="name" value="{{ $tracker->name }}" required>
                </div>
                <div>
                    <label>Assignment Title</label>
                    <input type="text" name="title" value="{{ $tracker->title }}" required>
                </div>                
                <div>
                    <label>Status</label>
                    <select name="status">
                        <option value="pending" {{ $tracker->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="submitted" {{ $tracker->status == 'submitted' ? 'selected' : '' }}>Submitted</option>
                    </select>
                </div>
                <button type="submit">UPDATE ASSIGNMENT</button>
            </form>
        </div>
    </body>
</html>