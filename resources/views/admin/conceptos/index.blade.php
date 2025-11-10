<x-admin-layout :breadcrumb="[
    [
        'name' => 'Dashboard',
        'route' => route('admin.dashboard')
    ],
    [
        'name' => 'Conceptos'
    ]

]">
<div class="col-span-12">
    <livewire:conceptos-table />
</div>
</x-admin-layout>