<x-app-layout>
    <x-slot name="header">
        <div class="flex items-start justify-between gap-4">
            <div>
                <div class="text-sm text-gray-500">
                    <a class="underline" href="{{ route('projects.index') }}">Proyectos</a>
                    <span class="mx-1">/</span>
                    <a class="underline" href="{{ route('projects.show', $project) }}">{{ $project->name }}</a>
                </div>
                <h2 class="font-semibold text-xl">Nuevo módulo</h2>
                <p class="text-sm text-gray-500 mt-1">
                    Define el módulo del semillero y su <span class="font-medium">Spec</span> para generar el paquete (ZIP).
                </p>
            </div>
        </div>
    </x-slot>

    <div class="p-6">
        <div class="max-w-4xl mx-auto space-y-6">

            {{-- Info rápida --}}
            <div class="bg-white border rounded-lg p-5 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="text-sm text-gray-500">Proyecto</div>
                        <div class="font-semibold">{{ $project->name }}</div>
                        @if(!empty($project->description))
                            <div class="text-sm text-gray-600 mt-1">{{ $project->description }}</div>
                        @endif
                    </div>
                    <span class="text-xs border rounded-md px-2 py-1 bg-gray-50 text-gray-700">
                        Módulo nuevo
                    </span>
                </div>
            </div>

            {{-- Form --}}
            <div class="bg-white border rounded-lg shadow-sm">
                <form method="POST" action="{{ route('modules.store', ['project' => $project->id]) }}" class="p-6 space-y-6">
                    @csrf

                    {{-- Sección: Identidad --}}
                    <div>
                        <h3 class="text-base font-semibold">Identidad del módulo</h3>
                        <p class="text-sm text-gray-500 mt-1">Nombre visible + slug estable para rutas y carpetas.</p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label class="block text-sm font-medium">Nombre</label>
                                <input
                                    name="name"
                                    class="mt-1 w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-black/20"
                                    value="{{ old('name', 'Bandejero - Bandejas') }}"
                                    placeholder="Ej: Bandejero - Bandejas"
                                    required
                                />
                                @error('name') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium">Slug (kebab-case)</label>
                                <input
                                    name="slug"
                                    class="mt-1 w-full border rounded-md px-3 py-2 font-mono text-sm focus:outline-none focus:ring-2 focus:ring-black/20"
                                    value="{{ old('slug', 'bandejas') }}"
                                    placeholder="bandejas"
                                    required
                                />
                                <div class="text-xs text-gray-500 mt-1">Ej: bandejas · injertos · mantenimiento-incidencias</div>
                                @error('slug') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <hr class="border-gray-100">

                    {{-- Sección: Entrada --}}
                    <div>
                        <h3 class="text-base font-semibold">Entrada</h3>
                        <p class="text-sm text-gray-500 mt-1">Puedes partir de JSON o texto (IA en siguientes hitos).</p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label class="block text-sm font-medium">Modo de entrada</label>
                                <select name="input_mode" class="mt-1 w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-black/20" required>
                                    <option value="json" @selected(old('input_mode','json')==='json')>JSON</option>
                                    <option value="text" @selected(old('input_mode')==='text')>Texto</option>
                                    <option value="yaml" @selected(old('input_mode')==='yaml')>YAML (próximo hito)</option>
                                </select>
                                @error('input_mode') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium">Descripción (opcional)</label>
                                <textarea
                                    name="input_text"
                                    class="mt-1 w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-black/20"
                                    rows="3"
                                    placeholder="Ej: módulo de bandejas con variedad, fecha siembra, estado, riego, incidencias..."
                                >{{ old('input_text') }}</textarea>
                                @error('input_text') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <hr class="border-gray-100">

                    {{-- Sección: Spec --}}
                    <div>
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="text-base font-semibold">Spec JSON</h3>
                                <p class="text-sm text-gray-500 mt-1">
                                    Base del generador: migrations, models, controllers, requests y tests.
                                </p>
                            </div>
                            <span class="text-xs border rounded-md px-2 py-1 bg-blue-50 border-blue-200 text-blue-700">
                                Requerido
                            </span>
                        </div>

                        <textarea
                            name="spec_json"
                            class="mt-3 w-full border rounded-md px-3 py-3 font-mono text-sm bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-black/20"
                            rows="18"
                            required
                        >{{ old('spec_json', $exampleSpecJson) }}</textarea>

                        @error('spec_json') <div class="text-red-600 text-sm mt-2">{{ $message }}</div> @enderror

                        <div class="text-xs text-gray-500 mt-2">
                            Tip: mantén el spec pequeño para MVP (campos esenciales del semillero).
                        </div>
                    </div>

                    {{-- Acciones (sticky para que siempre veas el botón) --}}
                    <div class="pt-2">
                        <div class="sticky bottom-4 bg-white/95 backdrop-blur border rounded-lg p-4 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                            <div class="text-sm text-gray-600">
                                Al crear el módulo podrás generar el <span class="font-medium">ZIP</span> desde su página.
                            </div>

                            <div class="flex items-center gap-3">
                                <a class="underline text-sm text-gray-700 hover:text-black" href="{{ route('projects.show', $project) }}">
                                    Cancelar
                                </a>

                                <button
                                    type="submit"
                                    class="w-full md:w-auto px-6 py-3 rounded-md bg-gray-900 text-white font-semibold border border-gray-900 hover:bg-black"
                                >
                                    Aceptar y crear módulo
                                </button>
                            </div>
                        </div>
                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>
