<x-app-layout>
    <x-slot name="header">
        <div class="flex items-start justify-between gap-4">
            <div class="min-w-0">
                <div class="text-sm text-gray-500">
                    <a class="underline" href="{{ route('projects.index') }}">Proyectos</a>
                    <span class="mx-1">/</span>
                    <a class="underline" href="{{ route('projects.show', $module->project) }}">
                        {{ $module->project->name }}
                    </a>
                    <span class="mx-1">/</span>
                    <span class="font-mono">{{ $module->slug }}</span>
                </div>

                <h2 class="font-semibold text-xl break-words">
                    {{ $module->name }}
                    <span class="text-sm text-gray-500">({{ $module->slug }})</span>
                </h2>

                <div class="text-sm text-gray-500 mt-1">
                    Módulo del semillero listo para generar su paquete de código.
                </div>
            </div>

            {{-- BOTÓN GENERAR ZIP (blindado) --}}
            <form method="POST" action="{{ route('modules.generate', $module) }}">
                @csrf
                <button
                    type="submit"
                    style="
                        position:relative;
                        z-index:50;
                        background:#111827;
                        color:#ffffff;
                        font-weight:600;
                        padding:0.6rem 1.25rem;
                        border-radius:0.375rem;
                        border:1px solid #111827;
                        cursor:pointer;
                    "
                >
                    Generar ZIP
                </button>
            </form>
        </div>
    </x-slot>

    <div class="p-6">
        <div class="max-w-5xl mx-auto space-y-6">

            {{-- RESUMEN --}}
            <div class="bg-white border rounded-lg p-5 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div class="space-y-2">
                        <div class="text-sm text-gray-500">Proyecto</div>
                        <div class="font-semibold">
                            <a class="underline" href="{{ route('projects.show', $module->project) }}">
                                {{ $module->project->name }}
                            </a>
                        </div>

                        <div class="text-sm text-gray-600">
                            Estado del módulo:
                            <span class="inline-flex items-center px-2 py-1 rounded-md text-xs border
                                @if($module->status === 'generated') bg-green-50 border-green-200 text-green-700
                                @elseif($module->status === 'ready') bg-blue-50 border-blue-200 text-blue-700
                                @elseif($module->status === 'draft') bg-yellow-50 border-yellow-200 text-yellow-700
                                @else bg-gray-50 border-gray-200 text-gray-700 @endif
                            ">
                                {{ $module->status }}
                            </span>
                        </div>
                    </div>

                    {{-- ÚLTIMA GENERACIÓN --}}
                    <div class="w-full max-w-sm border rounded-lg p-4 bg-gray-50">
                        <div class="text-sm font-semibold">Última generación</div>

                        @php $last = $module->generations->first(); @endphp

                        @if(!$last)
                            <div class="text-sm text-gray-600 mt-1">
                                Aún no se ha generado ningún ZIP.
                            </div>
                        @else
                            <div class="text-sm text-gray-700 mt-1">
                                Generación #{{ $last->id }}
                                <span class="text-xs text-gray-500">
                                    · {{ $last->created_at?->diffForHumans() }}
                                </span>
                            </div>

                            <div class="mt-3 flex items-center gap-3">
                                <a class="underline text-sm" href="{{ route('generations.show', $last) }}">
                                    Ver detalle
                                </a>

                                @if($last->result_path)
                                    <a
                                        href="{{ route('generations.download', $last) }}"
                                        style="
                                            background:#111827;
                                            color:#ffffff;
                                            font-weight:600;
                                            padding:0.4rem 0.75rem;
                                            border-radius:0.375rem;
                                            text-decoration:none;
                                        "
                                    >
                                        Descargar ZIP
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- SPEC JSON --}}
            <div class="bg-white border rounded-lg shadow-sm">
                <div class="p-5 border-b">
                    <h3 class="text-lg font-semibold">Spec JSON</h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Contrato del módulo usado por el generador.
                    </p>
                </div>

                <div class="p-5">
                    <pre class="text-sm overflow-auto bg-gray-50 border rounded-md p-4 leading-relaxed">
{{ json_encode($module->spec_json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}
                    </pre>
                </div>
            </div>

            {{-- HISTORIAL DE GENERACIONES --}}
            <div class="bg-white border rounded-lg shadow-sm">
                <div class="p-5 border-b flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold">Generaciones</h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Historial de paquetes generados.
                        </p>
                    </div>

                    <span class="text-xs text-gray-500">
                        Total: {{ $module->generations->count() }}
                    </span>
                </div>

                <div class="p-5">
                    @if($module->generations->isEmpty())
                        <div class="rounded-md border border-dashed p-6 text-center">
                            <div class="text-gray-800 font-medium">
                                No hay generaciones todavía
                            </div>
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach($module->generations as $g)
                                <div class="border rounded-lg p-4 flex items-start justify-between gap-4">
                                    <div>
                                        <div class="font-semibold">
                                            <a class="underline" href="{{ route('generations.show', $g) }}">
                                                Generación #{{ $g->id }}
                                            </a>
                                        </div>
                                        <div class="text-sm text-gray-500 mt-1">
                                            {{ $g->created_at?->format('Y-m-d H:i') }}
                                            · {{ $g->created_at?->diffForHumans() }}
                                        </div>
                                    </div>

                                    @if($g->result_path)
                                        <a
                                            href="{{ route('generations.download', $g) }}"
                                            style="
                                                background:#111827;
                                                color:#ffffff;
                                                font-weight:600;
                                                padding:0.4rem 0.75rem;
                                                border-radius:0.375rem;
                                                text-decoration:none;
                                            "
                                        >
                                            Descargar ZIP
                                        </a>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
