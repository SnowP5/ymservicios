<x-admin-layout :breadcrumb="[
    [
        'name' => 'Dashboard',
        'route' => route('admin.dashboard')
    ],
    [
        'name' => 'Servicios',
        'route' => route('admin.servicios.index')
    ],
    [
        'name' => 'Editar Servicio'
    ]
]">
<div class="grid grid-cols-12 gap-[25px]">
    <div class="col-span-12">
      <div class="bg-white dark:bg-box-dark m-0 p-0 text-body dark:text-subtitle-dark text-[15px] rounded-10 relative">
         <div class="p-[25px]">
            <form action="{{ route('admin.servicios.update', $servicio) }}" method="POST">
                @csrf
                @method('PUT')
               <div class="ssm:grid ssm:grid-cols-12 max-ssm:flex-col max-ssm:flex gap-[25px]">
                    <div class="col-span-12 md:col-span-6 xl:col-span-4">
                        <label for="multa" class="inline-flex items-center w-[178px] mb-[10px] text-sm font-medium capitalize text-body dark:text-title-dark">Valor del servicio</label>
                        <div class="flex flex-col flex-1 md:flex-row">
                            <input value="{{ old('valor_servicio', $servicio->valor_servicio) }}" name="valor_servicio" type="tel" id="multa"  oninput="this.value = this.value.replace(/[^0-9]/g, '')" class=" rounded-4 border-normal border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark w-full focus:ring-primary focus:border-primary" placeholder="Ingresa el valor del servicio">
                            @error('valor_servicio') <span class="text-danger text-md">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-span-12 md:col-span-6 xl:col-span-4">
                        <label for="multa" class="inline-flex items-center w-[178px] mb-[10px] text-sm font-medium capitalize text-body dark:text-title-dark">Multa</label>
                        <div class="flex flex-col flex-1 md:flex-row">
                            <input value="{{ old('multa', $servicio->multa) }}" name="multa" type="tel" id="multa"  oninput="this.value = this.value.replace(/[^0-9]/g, '')" class=" rounded-4 border-normal border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark w-full focus:ring-primary focus:border-primary" placeholder="Ingresa la multa correspondiente">
                            @error('multa') <span class="text-danger text-md">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-span-12">
                        <button type="submit" class="min-w-[180px] h-[50px] text-white bg-primary hover:bg-primary-hbr font-medium rounded-4 text-sm w-full sm:w-auto px-5 text-center inline-flex items-center justify-center capitalize transition-all duration-300 ease-linear" data-te-ripple-init data-te-ripple-color="light">Guardar</button>
                        {{-- <a onClick="confirmDelete()" class="min-w-[180px] h-[50px] text-white bg-danger hover:bg-danger-hbr font-medium rounded-4 text-sm w-full sm:w-auto px-5 text-center inline-flex items-center justify-center capitalize transition-all duration-300 ease-linear"  data-te-ripple-init data-te-ripple-color="light">Eliminar</a> --}}
                    </div>
               </div>
            </form>
         </div>
      </div>
   </div>
</div>

<form action="{{ route('admin.servicios.destroy', $servicio) }}" method="POST" id="delete-form">

    @csrf
    @method('DELETE')

</form>

@push('js')
    <script>
        function confirmDelete() {
            Swal.fire({
                title: "¿Estás seguro?",
                text: "No podrás revertir esto!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Si, eliminar!",
                cancelButtonText: "Cancelar"
                }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form').submit();
                }
            });
        }
    </script>
@endpush
</x-admin-layout>