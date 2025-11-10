<x-admin-layout :breadcrumb="[
    [
        'name' => 'Dashboard',
        'route' => route('admin.dashboard')
    ],
    [
        'name' => 'Gastos',
        'route' => route('admin.gastos.index')
    ],
    [
        'name' => $gasto->concepto->name ?? 'Editar Gasto'
    ]
]">
<div class="grid grid-cols-12 gap-[25px]">
    <div class="col-span-12">
      <div class="bg-white dark:bg-box-dark m-0 p-0 text-body dark:text-subtitle-dark text-[15px] rounded-10 relative">
         <div class="p-[25px]">
            <form action="{{ route('admin.gastos.update', $gasto) }}" method="POST">
                @csrf
                @method('PUT')
               <div class="ssm:grid ssm:grid-cols-12 max-ssm:flex-col max-ssm:flex gap-[25px]">
                    <div class="col-span-12 md:col-span-6 xl:col-span-4">
                        <label for="n_factura" class="inline-flex items-center w-[178px] mb-[10px] text-sm font-medium capitalize text-body dark:text-title-dark">Número de factura</label>
                        <div class="flex flex-col flex-1 md:flex-row">
                            <input value="{{ old('n_factura', $gasto->n_factura) }}" name="n_factura" type="text" id="n_factura" class=" rounded-4 border-normal border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark w-full focus:ring-primary focus:border-primary" placeholder="Ingresa el número de factura">
                                
                        </div>
                        @error('n_factura') <span class="text-danger text-md">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-span-12 md:col-span-6 xl:col-span-4">
                        <label for="empresa" class="inline-flex items-center w-[178px] mb-[10px] text-sm font-medium capitalize text-body dark:text-title-dark">Empresa</label>
                        <div class="flex flex-col flex-1 md:flex-row">
                            <input value="{{ old('empresa', $gasto->empresa) }}" name="empresa" type="text" id="empresa" class=" rounded-4 border-normal border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark w-full focus:ring-primary focus:border-primary" placeholder="Ingresa el nombre de la empresa">
                        </div>
                                @error('empresa') <span class="text-danger text-md">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-span-12 md:col-span-6 xl:col-span-4">
                        <label for="concepto_id" class="inline-flex items-center w-[178px] mb-[10px] text-sm font-medium capitalize text-body dark:text-title-dark">Concepto</label>
                        <div class="">
                            <select value="{{ old('concepto_id') }}" name="concepto_id" data-te-select-init data-te-select-filter="true" data-te-select-init data-te-class-select-input="py-[13px] px-[20px] w-full capitalize [&~span]:top-[15px] [&~span]:w-[15px] [&~span]:h-[15px] [&~span]:text-body dark:[&~span]:text-white text-light dark:text-subtitle-dark border-normal dark:border-box-dark-up border-1 rounded-4 dark:bg-box-dark-up outline-none ltr:[&~span]:right-[0.75rem] rtl:[&~span]:left-[0.75rem] rtl:[&~span]:right-auto" data-te-class-notch-leading="!border-0 !shadow-none group-data-[te-input-focused]:shadow-none group-data-[te-input-focused]:border-none" data-te-class-notch-middle="!border-0 !shadow-none !outline-none" data-te-class-notch-trailing="!border-0 !shadow-none !outline-none" required>
                                @foreach ($conceptos as $concepto)
                                    <option value="{{ $concepto->id }}"
                                        @selected(old('concepto_id', $gasto->concepto_id) == $concepto->id)>{{ $concepto->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-span-12 md:col-span-6 xl:col-span-4">
                        <label for="descripcion" class="inline-flex items-center w-[178px] mb-[10px] text-sm font-medium capitalize text-body dark:text-title-dark">Descripción</label>
                        <div class="flex flex-col flex-1 md:flex-row">
                            <input value="{{ old('descripcion', $gasto->descripcion) }}" name="descripcion" type="text" id="descripcion" class=" rounded-4 border-normal border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark w-full focus:ring-primary focus:border-primary" placeholder="Ingresa una descripción">
                        </div>
                                @error('descripcion') <span class="text-danger text-md">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-span-12 md:col-span-6 xl:col-span-4">
                        <label for="valor" class="inline-flex items-center w-[178px] mb-[10px] text-sm font-medium capitalize text-body dark:text-title-dark">Valor</label>
                        <div class="flex flex-col flex-1 md:flex-row">
                            <input value="{{ old('valor', $gasto->valor) }}" name="valor" type="text" id="valor" class=" rounded-4 border-normal border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark w-full focus:ring-primary focus:border-primary" placeholder="Ingreasa el valor del gasto" required>
                        </div>
                                @error('valor') <span class="text-danger text-md">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-span-12">
                        <button type="submit" class="min-w-[180px] h-[50px] text-white bg-primary hover:bg-primary-hbr font-medium rounded-4 text-sm w-full sm:w-auto px-5 text-center inline-flex items-center justify-center capitalize transition-all duration-300 ease-linear" data-te-ripple-init data-te-ripple-color="light">Guardar</button>
                        <a onClick="confirmDelete()" class="min-w-[180px] h-[50px] text-white bg-danger hover:bg-danger-hbr font-medium rounded-4 text-sm w-full sm:w-auto px-5 text-center inline-flex items-center justify-center capitalize transition-all duration-300 ease-linear"  data-te-ripple-init data-te-ripple-color="light">Eliminar</a>
                    </div>
               </div>
            </form>
         </div>
      </div>
   </div>
</div>

<form action="{{ route('admin.gastos.destroy', $gasto) }}" method="POST" id="delete-form">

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