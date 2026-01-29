<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between relative z-40">
            <div>
                <div class="text-sm text-gray-500">
                    <a class="underline" href="{{ route('projects.index') }}">Proyectos</a>
                    <span class="mx-1">/</span>
                    <span>{{ $project->name }}</span>
                </div>
                <h2 class="font-semibold text-xl">{{ $project->name }}</h2>
            </div>

            <a
                class="inline-flex items-center gap-2 px-3 py-2 rounded-md bg-black text-white text-sm hover:opacity-90 cursor-pointer relative z-50"
                href="{{ route('modules.create', ['project' => $project->id]) }}"
            >
                + Nuevo módulo
            </a>
        </div>
    </x-slot>

    <div class="p-6 space-y-6">
        {{-- Descripción del proyecto --}}
        <div class="bg-white p-6 rounded-lg shadow-sm border">
            <h3 class="text-lg font-semibold mb-1">Descripción</h3>

            @if(!empty($project->description))
                <p class="text-gray-700">{{ $project->description }}</p>
            @else
                <p class="text-gray-500 text-sm">Sin descripción.</p>
            @endif
        </div>

        {{-- Módulos --}}
        <div class="bg-white p-6 rounded-lg shadow-sm border">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-semibold">Módulos</h3>
                    <p class="text-sm text-gray-500">Define módulos del semillero y genera su paquete (ZIP).</p>
                </div>

                <a
                    href="{{ route('modules.create', ['project' => $project->id]) }}"
                    class="inline-flex mt-4 items-center justify-center gap-2 px-5 py-2.5 rounded-md bg-gray-900 text-white font-semibold border border-gray-900 hover:bg-black w-full sm:w-auto"
                >
                    <span class="text-lg leading-none">＋</span>
                    Crear primer módulo
                </a>
            </div>

            @if($project->modules->isEmpty())
                <div class="rounded-md border border-dashed p-6 text-center">
                    <div class="text-gray-800 font-medium">Aún no hay módulos</div>
                    <div class="text-sm text-gray-500 mt-1">
                        Empieza con uno de ejemplo: <span class="font-medium">Bandejas</span>, <span class="font-medium">Injertos</span> o <span class="font-medium">Mantenimiento</span>.
                    </div>

                    <a
                        class="inline-flex mt-4 items-center gap-2 px-5 py-2.5 rounded-md
                           bg-black text-black font-medium
                           border border-black
                           shadow-sm
                           hover:bg-gray-900 hover:shadow-md
                           focus:outline-none focus:ring-2 focus:ring-black/30"
                        href="{{ route('modules.create', ['project' => $project->id]) }}"
                    >
                        Crear primer módulo
                    </a>

                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($project->modules as $m)
                        <div class="border rounded-lg p-4 hover:shadow-sm transition">
                            <div class="flex items-start justify-between gap-4">
                                <div class="min-w-0">
                                    <a class="text-base font-semibold underline break-words" href="{{ route('modules.show', $m) }}">
                                        {{ $m->name }}
                                    </a>
                                    <div class="text-sm text-gray-500 mt-1">
                                        Slug: <span class="font-mono">{{ $m->slug }}</span>
                                    </div>
                                </div>

                                {{-- Estado como badge --}}
                                <span class="shrink-0 inline-flex items-center px-2 py-1 rounded-md text-xs border
                                    @if($m->status === 'generated') bg-green-50 border-green-200 text-green-700
                                    @elseif($m->status === 'ready') bg-blue-50 border-blue-200 text-blue-700
                                    @elseif($m->status === 'draft') bg-yellow-50 border-yellow-200 text-yellow-700
                                    @else bg-gray-50 border-gray-200 text-gray-700 @endif
                                ">
                                    {{ $m->status }}
                                </span>
                            </div>

                            <div class="mt-4 flex items-center justify-between">
                                <div class="text-xs text-gray-500">
                                    @if($m->generations->isNotEmpty())
                                        Última gen: #{{ $m->generations->first()->id }}
                                        · {{ optional($m->generations->first()->created_at)->diffForHumans() }}
                                    @else
                                        Sin generaciones aún
                                    @endif
                                </div>

                                <a class="text-sm underline" href="{{ route('modules.show', $m) }}">
                                    Abrir →
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
