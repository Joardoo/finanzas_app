@props(['active'])

@php
// AQUÍ ESTÁ EL TRUCO:
// Estado Activo (?): Antes era text-gray-900 (negro). Lo cambiamos a text-white (blanco).
// Estado Inactivo (:): Antes era text-gray-500. Lo cambiamos a text-gray-300 (gris claro).
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-indigo-400 text-sm font-medium leading-5 text-white focus:outline-none focus:border-indigo-700 transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-300 hover:text-white hover:border-gray-300 focus:outline-none focus:text-white focus:border-gray-300 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>