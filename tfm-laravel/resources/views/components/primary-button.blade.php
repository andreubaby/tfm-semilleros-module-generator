@props(['type' => 'button'])

<button
    type="{{ $type }}"
    {{ $attributes->merge([
        'class' => 'inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-md bg-gray-900 text-white font-semibold border border-gray-900 hover:bg-black focus:outline-none focus:ring-2 focus:ring-black/20'
    ]) }}
>
    {{ $slot }}
</button>
