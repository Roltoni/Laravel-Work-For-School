<x-app-layout>
    <div class="container">
        <h1>Create post</h1>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{route('store')}}" method="post">
            @csrf
            <div>
                <label for="title">Title:</label>
                <input type="text" id="title" name="title">
            </div>

            <div>
                <label for="content">Content:</label>
                <textarea name="content" id="content"></textarea>
            </div>
            <input type="submit" value="Create">
        </form>
    </div>
</x-app-layout>