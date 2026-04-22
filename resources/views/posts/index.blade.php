<x-app-layout>
    <div class="container">
    <h1>All posts</h1>
    <a href="{{route('create')}}">Create post</a>
    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif
    <ul>
        @foreach($posts as $post)
            <li class="box">
                <h2>Title: {{ $post->title }}</h2>
                <p>Content: {{ $post->content }}</p>

                <div>
                    <a href="{{route('show',[$post->id])}}">Show</a>
                    <a href="{{route('edit', [$post->id])}}">Edit</a>

                    <form action="{{route('destroy', [$post->id])}}" method="post">
                        @csrf
                        @method('delete')
                        <input type="submit" value="Delete">
                    </form>
                </div>
            </li>
        @endforeach
    </ul>
</div>
</x-app-layout>
