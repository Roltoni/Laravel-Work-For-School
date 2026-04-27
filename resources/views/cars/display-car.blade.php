<x-app-layout>
    <div class="container">

        <ul>
            <li class="box">
                <p>Name: {{ $car->getName() }}</p>
            </li>

            <li class="box">
                <p>Year: {{ $car->getYear() }}</p>
            </li>

            <li class="box">
                <p>Total distance: {{ $car->getTotalDistance() }}</p>
            </li>
        </ul>

    </div>
</x-app-layout>