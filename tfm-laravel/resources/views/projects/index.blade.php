<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Proyectos</h2>
    </x-slot>

    <div class="p-6 space-y-4">
        <a class="underline" href="{{ route('projects.create') }}">+ Nuevo proyecto</a>

        <div class="bg-white p-4 rounded shadow">
            @if($projects->isEmpty())
                <p>No hay proyectos todavía.</p>
            @else
                <ul class="space-y-2">
                    @foreach($projects as $p)
                        <li>
                            <a class="underline" href="{{ route('projects.show', $p) }}">
                                {{ $p->name }}
                            </a>
                            <span class="text-sm text-gray-500">({{ $p->modules_count }} módulos)</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</x-app-layout>
