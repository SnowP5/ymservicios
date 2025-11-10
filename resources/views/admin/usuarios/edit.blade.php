<x-admin-layout :breadcrumb="[
    [
        'name' => 'Dashboard',
        'route' => route('admin.dashboard')
    ],
    [
        'name' => 'Usuarios',
        'route' => route('admin.usuarios.index')
    ],
    [
        'name' => $usuario->name
    ]

]">

<div class="grid grid-cols-12 gap-[25px]">
    <div class="col-span-12">
      <div class="bg-white dark:bg-box-dark m-0 p-0 text-body dark:text-subtitle-dark text-[15px] rounded-10 relative">
         <div class="p-[25px]">
            <form action="{{ route('admin.usuarios.update', $usuario) }}" method="POST">
                @csrf
                @method('PUT')
               <div class="ssm:grid ssm:grid-cols-12 max-ssm:flex-col max-ssm:flex gap-[25px]">
                    <div class="col-span-12 md:col-span-6 xl:col-span-4">
                        <label for="name" class="inline-flex items-center w-[178px] mb-[10px] text-sm font-medium capitalize text-body dark:text-title-dark">Nombre:</label>
                        <div class="flex flex-col flex-1 md:flex-row">
                            <input value="{{ old('name', $usuario->name) }}" name="name" type="text" id="name" class=" rounded-4 border-normal border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark w-full focus:ring-primary focus:border-primary" placeholder="Ingresa el nombre del usuario">
                        </div>
                        @error('name') <span class="text-danger text-md">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-span-12 md:col-span-6 xl:col-span-4">
                        <label for="email" class="inline-flex items-center w-[178px] mb-[10px] text-sm font-medium capitalize text-body dark:text-title-dark">Correo electrónico:</label>
                        <div class="flex flex-col flex-1 md:flex-row">
                            <input value="{{ old('email', $usuario->email) }}" name="email" type="text" id="email" class=" rounded-4 border-normal border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark w-full focus:ring-primary focus:border-primary" placeholder="Ingresa el correo electrónico">

                        </div>
                        @error('email') <span class="text-danger text-md">{{ $message }}</span> @enderror

                    </div>
                    <div class="col-span-12 md:col-span-6 xl:col-span-4">
                        <label for="password" class="inline-flex items-center w-[178px] mb-[10px] text-sm font-medium capitalize text-body dark:text-title-dark">Contraseña:</label>
                        <div class="relative w-full">
                            <div class="absolute inset-y-0 end-0 flex items-center px-[15px]">
                                <input class="hidden js-password-toggle" id="toggle" type="checkbox">
                                <label class=" rounded cursor-pointer text-light text-[15px] js-password-label dark:text-subtitle-dark" for="toggle"><i class="uil uil-eye-slash"></i></label>
                            </div>
                            <input class="flex items-center shadow-none py-[10px] px-[20px] h-[48px] border-1 border-normal dark:bg-box-dark-up dark:border-box-dark-up rounded-4 w-full text-[14px] font-normal leading-[1.5] placeholder:text-[#A0A0A0] focus:ring-primary focus:border-primary js-password outline-none text-body dark:text-subtitle-dark " id="password" type="password" name="password" placeholder="Ingresa la contraseña">
                           
                        </div>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Mínimo 8 caracteres</p>
                            @error('password') <span class="text-danger text-md">{{ $message }}</span> @enderror
                    </div>
                    <!-- Select de rol -->
                    <div class="col-span-12 md:col-span-6 xl:col-span-4">
                        <label for="role_id" class="inline-flex items-center w-[178px] mb-[10px] text-sm font-medium capitalize text-body dark:text-title-dark">Rol:</label>
                        <div class="flex flex-col flex-1 md:flex-row">
                            <select name="role_id" id="role_id" class="rounded-4 border-normal border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none text-body dark:text-subtitle-dark w-full focus:ring-primary focus:border-primary">
                                <option value="">Seleccione un rol</option>
                                @foreach($roles as $id => $name)
                                    <option value="{{ $id }}" @selected(old('role_id', $usuario->roles->first()?->id) == $id)>{{ ucfirst($name) }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('role_id') <span class="text-danger text-md">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-span-12">
                        <button type="submit" class="min-w-[180px] h-[50px] text-white bg-primary hover:bg-primary-hbr font-medium rounded-4 text-sm w-full sm:w-auto px-5 text-center inline-flex items-center justify-center capitalize transition-all duration-300 ease-linear" data-te-ripple-init data-te-ripple-color="light">Actualizar</button>
                    </div>
               </div>
            </form>
         </div>
      </div>
   </div>
</div>

</x-admin-layout>