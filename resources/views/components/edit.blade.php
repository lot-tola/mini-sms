<x-layout>
    <div class="mt-5">
        <h1 class="text-center text-3xl">Edit Message</h1>
        <form class="flex flex-col gap-5 mt-6 justify-center items-center" action="/posts/{{$post->id}}" method="POST">
            @csrf
            @method('PUT')
            <label class="hidden" for="message">Edit</label>
            <input type="text" id="message" name="message" class="input input-primary" value="{{$post->message}}"/>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>

</x-layout>
