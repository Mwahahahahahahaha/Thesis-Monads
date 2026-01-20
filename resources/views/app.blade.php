<x-base>

<x-slot name="section1">
    <a href="{{ route('About') }}" class="btn btn-primary">
        About
    </a>
</x-slot>

<x-slot name="section2">
    <a href="{{ route('Tutees') }}" class="btn btn-primary">
        Tutees
    </a>
</x-slot>

<x-slot name="content">
<h1 class="text-4xl font-bold">Home</h1>
<p class="mt-4 text-lg">
    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque non ligula orci. Sed fringilla iaculis neque sed efficitur.
</p>
</h1>
</x-slot>

</x-base>
