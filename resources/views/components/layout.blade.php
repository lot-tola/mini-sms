<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
       <title>Home Page</title>
    </head>
    <body>
        @if(session('success'))
        <div class="toast toast-top toast-center animate-fade-out">
            <div class="alert alert-success">
                <span>{{session('success')}}</span>
            </div>
        </div>
        @endif
        <nav class="flex w-1/2 justify-between mx-auto items-center mt-5">
            <h1 class="text-3xl font-extrabold">Light SMS</h1>
            @auth
            <ul class="flex gap-4 items-center">
                {{auth()->user()->name }}
                <form action="/logout" method="POST">
                    @csrf
                    <button class="btn btn-primary">Log out</button>
                </form>
            </ul>
            @else
            <ul class="flex gap-4">
                <li class="list-none btn btn-outline"><a href="/login">Sign In</a></li>
                <li class="list-none btn btn-outline"><a href="/signup">Sign Up</a></li>
            </ul>
            @endauth

        </nav>
        {{$slot}}

    </body>

</html>
