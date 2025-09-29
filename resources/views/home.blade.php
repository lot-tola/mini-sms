<x-layout>
    <form class="block w-full max-w-md mt-5 mx-auto" method="POST" action="/posts/">
        @csrf
        <label for="message" class="hidden"></label>
        <input class="input input-primary mr-4" placeholder="Create new post..." type="text" required name="message" id="message"/>
        <button type="submit" class="btn btn-primary">Create</button>
    </form>

    <div class="max-w-1/2 mx-auto flex flex-col p-4 mt-10 gap-5">
    <ul class="list bg-base-100 rounded-box shadow-md ">
        @foreach($posts as $post)
              <li class="list-row ">
                <div><img class="size-10 rounded-box" src="https://img.daisyui.com/images/profile/demo/1@94.webp"/></div>
                <div>
                  <div>{{ $post->user ? $post->user->name : 'Anonymous' }}</div>
                    @if($post->updated_at != $post->created_at)
                  <div class="text-xs uppercase font-semibold opacity-60">edited</div>
                    @endif
                </div>
                <p class="list-col-wrap text-xs">
                    {{ $post->message }}
                </p>
                <p>{{$post->created_at->diffForHumans()}}</p>
                @can('update', $post)
                <a class="btn btn-square btn-ghost" href="/posts/{{$post->id}}/edit">
                    E
                </a>
                <form action="/posts/{{$post->id}}" method="POST">
                    @csrf
                    @method("DELETE")
                    <button class="btn btn-square btn-ghost" onclick="confirm('Are you sure you want to delete this?')">
                        X
                    </button>
                </form>
                @endcan
              </li>


        @endforeach
                    </ul>
    </div>
</x-layout>
