<x-admin-layout :breadcrumb="[
    [
        'name' => 'Dashboard',
        'route' => route('admin.dashboard')
    ],
    [
        'name' => 'Servicios'
    ]

]">
<div class="col-span-12">
    <livewire:servicios-table />
</div>
</x-admin-layout>