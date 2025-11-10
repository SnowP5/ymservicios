<x-admin-layout :breadcrumb="[
    [
        'name' => 'Dashboard',
        'route' => route('admin.dashboard')
    ],
    [
        'name' => 'Clientes a creditos',
        'route' => route('admin.clients.index')
    ],
    [
        'name' => 'Nuevo'
    ]

]">

<div class="grid grid-cols-12 gap-[25px]">
    <div class="col-span-12 xl:col-span-6">
        <div class="bg-white dark:bg-box-dark m-0 p-0 text-body dark:text-subtitle-dark text-[15px] rounded-10 relative">
            <div class="p-[25px]">
                <div class="grid grid-cols-12">
                    <div class="col-span-12 xl:col-span-8">
                        <form action="{{ route('admin.clients.store') }}" method="POST">
                            @csrf
                            <div class="mb-6">
                                <label for="name" class="block mb-2 text-sm font-medium text-gray-900 capitalize dark:text-title-dark">Nombre del cliente</label>
                                <input type="text" value="{{ old('name') }}" name="name" id="name" class="w-full rounded-4 border-normal border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark focus:ring-primary focus:border-primary" placeholder="Por favor ingrese el nombre del cliente" required>
                                @error('name') <span class="text-danger text-md">{{ $message }}</span> @enderror
                            </div>
                            <button type="submit" class="min-w-[180px] h-[50px] text-white bg-primary hover:bg-primary-hbr font-medium rounded-4 text-sm w-full sm:w-auto px-5 text-center inline-flex items-center justify-center capitalize transition-all duration-300 ease-linear" data-te-ripple-init data-te-ripple-color="light">Guardar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</x-admin-layout>