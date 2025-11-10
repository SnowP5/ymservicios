<x-admin-layout :breadcrumb="[
    [
        'name' => 'Dashboard',
        'route' => route('admin.dashboard')
    ],
    [
        'name' => 'Gastos'
    ]

]">
<div class="col-span-12">
    <livewire:gastos-table />
</div>
</x-admin-layout>