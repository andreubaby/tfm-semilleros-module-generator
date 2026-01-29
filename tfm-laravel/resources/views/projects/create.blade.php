<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Nuevo proyecto</h2>
    </x-slot>

    <div class="p-6">
        <form class="space-y-4 bg-white p-4 rounded shadow" method="POST" action="{{ route('projects.store') }}">
            @csrf

            <div>
                <label class="block font-medium">Nombre</label>
                <input class="w-full border rounded p-2" name="name" value="{{ old('name') }}" required>
                @error('name') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="block font-medium">Descripción</label>
                <textarea class="w-full border rounded p-2" name="description" rows="3">{{ old('description') }}</textarea>
                @error('description') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            <button class="px-4 py-2 bg-black text-white rounded">Crear</button>
        </form>
    </div>
</x-app-layout>
