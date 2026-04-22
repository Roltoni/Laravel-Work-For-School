<x-app-layout>
    <div class="container">
        <li class="box">
            <p>Name: {{ $car->getName() }}</p>
        </li>
        <li class="box">
            <p>Year: {{ $car->getYear() }}</p>
        </li>
        <li class="box">
            <p>Total distance: {{ $car->showTotalDistance() }}</p>
        </li>

</div>
</x-app-layout>