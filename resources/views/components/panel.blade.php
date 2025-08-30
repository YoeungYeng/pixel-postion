@php
    $classes = "bg-white/10 p-6 rounded-2xl shadow-md space-y-6 hover:border-blue-800 border transition duration-100 border-transparent";
@endphp

<div {{ $attributes(['class' => $classes]) }}>
    {{ $slot }}
</div>
