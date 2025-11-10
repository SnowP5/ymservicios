<x-admin-layout :breadcrumb="[
    [
        'name' => 'Dashboard',
        'route' => route('admin.dashboard')
    ],
    [
        'name' => 'Clientes'
    ]

]">
<div class="col-span-12">
    <livewire:clients-table />
</div>
</x-admin-layout>