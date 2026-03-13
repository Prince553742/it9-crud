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
            <h1>ADD YOUR ASSIGNMENT NOW</h1>
            <p>Guaranteed your safety is on US</p>
            <a href="/" class="backbtn">BACK TO MAIN</a>
            <form action="/assignment" method="POST" class="form">
                @csrf
                <div>
                    <label for="name">Name</label>
                    <input type="text" name="name" placeholder="ex. prince" required>
                </div>
                <div>
                    <label for="title">Assignment Title</label>
                    <input type="text" name="title" placeholder="ex. physic" required>
                </div>                
                <div>
                    <label for="status">Status</label>
                    <select name="status" id="status">
                        <option value="pending">Pending</option>
                        <option value="submitted">Submitted</option>
                    </select>
                </div>
                <button>ADD ASSIGMENT NOW</button>
            </form>
        </div>
    </body>
</html>
