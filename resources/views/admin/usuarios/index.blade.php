<x-admin-layout :breadcrumb="[
    [
        'name' => 'Dashboard',
        'route' => route('admin.dashboard')
    ],
    [
        'name' => 'Usuarios'
    ]

]">
<div class="col-span-12">
    <livewire:usuarios-table />
</div>
</x-admin-layout>