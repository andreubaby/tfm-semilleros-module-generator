<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Generación #{{ $generation->id }}</h2>
    </x-slot>

    <div class="p-6 space-y-4">
        <div class="bg-white p-4 rounded shadow space-y-2">
            <div>Módulo: <a class="underline" href="{{ route('modules.show', $generation->module) }}">{{ $generation->module->name }}</a></div>
            <div>Spec hash: <code class="text-sm">{{ $generation->spec_hash }}</code></div>
            <div>LLM: <b>{{ $generation->llm_used ? 'sí' : 'no' }}</b></div>

            @if($generation->summary)
                <div class="mt-3">
                    <h3 class="font-semibold">Resumen</h3>
                    <pre class="text-sm overflow-auto">{{ json_encode($generation->summary, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                </div>
            @endif

            <div class="mt-3">
                <a class="underline" href="{{ route('generations.download', $generation) }}">Descargar ZIP</a>
            </div>
        </div>
    </div>
</x-app-layout>
