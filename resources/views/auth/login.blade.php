<x-layout>
    <div class="flex flex-col items-center">
        <h1 class="text-3xl font-extrabold mt-10">Welcome back to Light SMS</h1>
        <form action="/login" method="POST" class="mt-10 flex gap-6 flex-col items-center">
            @csrf
            <div class="flex items-center gap-5">
                <label for="email" class="hidden">Email:</label>
                <input type="email" class="input input-primary" name="email" id="email" placeholder="example@email.com" required/>
            </div>
                @error('email')
                    <div class="label">

                    {{$message}}
                    </div>
                @enderror
            <div class="flex items-center gap-5">
                <label for="password" class="hidden">Password:</label>
                <input type="password" class="input input-primary" name="password" id="password" placeholder=".........." required/>
            </div>
            <div class="flex gap-3 items-center justify-center">
                <input type="checkbox" id="rememberme" name="remember" value="remember"/>
                <label for="rememberme">Remember me</label>
            </div>
            <button type="submit" class="btn btn-primary">Log In</button>
        </form>
    </div>
</x-layout>
