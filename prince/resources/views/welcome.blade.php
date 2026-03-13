<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Student Assignment View Page</title>
        @vite (['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="container">
            <h1>ASSIGMENT SUBMISSION TRACKER</h1>
            <p>Track your assignment now!</p>
            <a href="/assignment/create" class="addbtn">ADD ASSIGNMENT</a>
        </div>
        @foreach ($trackers as $tracker)
            <div class="container1">
                    <div class="cons1">
                        <h3>Name of Student: {{$tracker->name}}</h3>
                        <p>Assignment Title: {{$tracker->title}}</p>
                        <p>Status: {{$tracker->status}}</p>
                    </div>
                    <div class="cons2">
                        <a href="/assignment/{{ $tracker->id }}/edit" class="edit">EDIT</a>
                        <form action="/assignment/{{ $tracker->id }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this data?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete">DELETE</button>
                        </form>
                    </div>
            </div>
        @endforeach
    </body>
</html>
