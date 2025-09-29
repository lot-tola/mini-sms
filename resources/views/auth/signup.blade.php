<x-layout>
    <div class="flex flex-col items-center">
        <h1 class="text-3xl font-extrabold mt-10">Welcome to Light SMS</h1>
        <form action="/signup" method="POST" class="mt-10 flex gap-6 flex-col items-center">
            @csrf
            <div class="flex items-center gap-5">
                <label for="name" class="hidden">Name:</label>
                <input type="text" class="input input-primary" name="name" id="name" placeholder="John Doe" required/>
            </div>
            <div class="flex items-center gap-5">
                <label for="email" class="hidden">Email:</label>
                <input type="email" class="input input-primary" name="email" id="email" placeholder="example@email.com" required/>
            </div>
            <div class="flex items-center gap-5">
                <label for="password" class="hidden">Password:</label>
                <input type="password" class="input input-primary" name="password" id="password" placeholder=".........." required/>
            </div>
            <div class="flex items-center gap-5">
                <label for="password_confirmation" class="hidden">Confirm:</label>
                <input type="password" class="input input-primary" name="password_confirmation" id="password_confirmation" placeholder=".........." required/>
            </div>
            <button type="submit" class="btn btn-primary">Sign Up</button>
        </form>
    </div>
</x-layout>
