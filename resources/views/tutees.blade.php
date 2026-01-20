<x-base>
    <x-slot name="section1">
        <a href="{{ route('Home') }}" class="btn btn-primary">
            Home
        </a>
    </x-slot>

    <x-slot name="section2">
        <a href="{{ route('About') }}" class="btn btn-primary">
            About
        </a>
    </x-slot>

    <x-slot name="content">
        <h1 class="text-4xl font-bold">Tutees</h1>
        <p class="mt-4 text-lg">
            <table class="table-fixed">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Course</th>
                        <th>Subject</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($responses as $i)
                        <tr>
                            <td class="w-1/3 px-4 py-2">{{ $i->payload->Name }}</td>
                            <td class="w-1/3 px-4 py-2">{{ $i->payload->Course }}</td>
                            <td class="w-1/3 px-4 py-2">{{ $i->payload->Subject }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </p>
    </x-slot>
</x-base>
