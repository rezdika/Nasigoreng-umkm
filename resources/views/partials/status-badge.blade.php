@php
$statusClasses = [
    'pending' => 'bg-yellow-100 text-yellow-800',
    'confirmed' => 'bg-blue-100 text-blue-800', 
    'preparing' => 'bg-orange-100 text-orange-800',
    'ready' => 'bg-purple-100 text-purple-800',
    'delivered' => 'bg-green-100 text-green-800',
    'cancelled' => 'bg-red-100 text-red-800'
];
$class = isset($status) && isset($statusClasses[$status]) ? $statusClasses[$status] : 'bg-gray-100 text-gray-800';
@endphp

<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $class }}">
    {{ ucfirst($status ?? 'unknown') }}
</span>
