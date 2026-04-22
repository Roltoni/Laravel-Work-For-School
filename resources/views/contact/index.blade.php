<x-app-layout>
    <div class="container">
    <h1>All contacts</h1>
    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    <ul>
        @foreach($contacts as $contact)
            <li class="box">
                <h2>Name: {{ $contact->name }}</h2>
                <p>Email: {{ $contact->email }}</p>
                <p>comment: {{ $contact->comment }}</p>
                <div>
            </li>
        @endforeach
    </ul>
    
</div>
</x-app-layout>