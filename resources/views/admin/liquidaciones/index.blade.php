<x-admin-layout :breadcrumb="[
    [
        'name' => 'Dashboard',
        'route' => route('admin.dashboard')
    ],
    [
        'name' => 'Liquidaciones'
    ]

]">
<div class="col-span-12">
    <livewire:liquidaciones-table />
</div>
</x-admin-layout>