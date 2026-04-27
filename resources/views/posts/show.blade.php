<x-app-layout>
    <div class="container">
        <a href="{{route('index')}}">All posts</a>
        <div class="box">
            <h1>Title: {{ $post->title }}</h1>
        </div>
        <div class="box">
            <p>{{ $post->content }}</p>
        </div>
        <div class="box">   
            <form method="POST" action="{{ route('posts.updateStatus',[$post->id]) }}">
                @csrf
                @method('patch')

                <input type="text" name="status" value="{{ $post->status }}">
                <button type="submit">Change Status</button>
            </form>
            <form method="POST" action="{{ route('duplicate',[$post->id]) }}">
                @csrf
                <button type="submit">Duplicate</button>
            </form>
        </div>
        </div>
    </div>
</x-app-layout>
