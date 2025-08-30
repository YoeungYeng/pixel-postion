@props(['tag', 'size' => 'base'])

@php
    $classes = "hover:bg-white/25 bg-white/10 rounded-lg transition duration-150";

    if ($size === "base") {
        $classes .= " px-5 py-1 text-sm";
    }

    if ($size === "small") {
        $classes .= " px-3 py-1 text-sm";
    }
@endphp

<a href="/tags/{{$tag->name}}" class="{{ $classes }}"> {{ ucwords($tag->name) }} </a>
