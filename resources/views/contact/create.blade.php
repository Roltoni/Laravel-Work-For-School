<x-app-layout>
<div class="container">
    <h1>Contact me!</h1>
     @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    <form action="{{route('contact.store')}}" method="post">
        @csrf
        <div>
            <label for="name">Name:</label>
            <input type="text" name="name" id="name">
        </div>
        <div>
            <label for="email">E-mail:</label>
            <input type="text" name="email" id="email">
        </div>
        <div>
            <label for="comment">comment:</label>
            <textarea name="comment" id="comment"></textarea>
        </div>
        <input type="Submit" value="Send!">
    </form>
</div>
</x-app-layout>