@props([
    'text' => 'Cari',
    'type' => 'submit',
])

<button type="{{ $type }}"
    {{ $attributes->merge(['class' => 'px-3.5 py-1.5 bg-[#2F9B45] hover:bg-[#26863A] active:bg-[#075B3C] active:scale-95 text-white text-xs font-semibold rounded-lg transition-all duration-100 shadow-xs flex items-center gap-1.5 cursor-pointer']) }}>
    <span>{{ $text }}</span>
</button>
