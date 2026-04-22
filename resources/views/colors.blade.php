<x-app-layout>
    <div class="container">
<h1>
        "Colors:
        @foreach($colors as $color)
            {{ $color }}@if(!$loop->last), @else.@endif
        @endforeach
        "
</h1>
</div class="container">
</x-app-layout>