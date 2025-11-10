<x-admin-layout :breadcrumb="[
    [
        'name' => 'Dashboard',
        'route' => route('admin.dashboard')
    ],
    [
        'name' => 'Configuración'
    ]
]">
    <div class="grid grid-cols-12 sm:gap-[25px] gap-y-[25px]">
        <!-- Start sidebar -->
        <div class="col-span-12 2xl:col-span-3">
            <!-- Auhtor -->
            <div class="bg-white dark:bg-box-dark rounded-[10px] text-center">
                <div class="sm:px-[25px] px-[15px] pt-[25px] pb-[18px]">
                    <figure class="relative mb-0 max-w-[120px] h-[120px] inline-block bg-normalBG dark:bg-box-dark-up rounded-full">
                        <img id="widget-profile-upload-image" class="max-w-[120px] min-w-[120px] h-[120px] rounded-full inline-block object-cover" src="{{ Storage::url($empresa->logo) }}" alt="{{ $empresa->nombre }}">
                    </figure>
                    <figcaption class="mt-[28px]">
                        <h3 class=" text-[18px] mb-[6px] font-medium text-dark dark:text-title-dark leading-[23px] hover:[&>a]:text-primary">
                            <a class="text-dark dark:text-subtitle-dark">{{ $empresa->nombre }}</a>
                            <p class="text-[15px] text-light dark:text-title-dark" href="#">{{ Auth::user()->name }}</p>
                            <p class="text-[15px] text-light dark:text-subtitle-dark">NIT: {{ $empresa->nit }}</p>
                        </h3>
                    </figcaption>
                </div>
                <div class="border-t border-regular dark:border-box-dark-up">
                    <nav class="px-[20px] pt-8 pb-5">
                        <ul class="listItemActive" role="tablist" data-te-nav-ref>
                            <li role="presentation">
                                <a href="#tabs-editProfile" data-te-toggle="pill" data-te-target="#tabs-editProfile" role="tab" aria-controls="tabs-editProfile" aria-selected="true" class="[&.active]:bg-primary/10 [&.active]:text-primary bg-transparent cursor-pointer dark:text-subtitle-dark duration-300 flex font-normal gap-[12px] items-center px-[10px] [&.active]:px-[20px] hover:px-[20px] py-[10px] rounded-[6px] text-[14px] text-light transition-[0.3s] active" data-te-nav-active>
                                <i class="uil uil-user text-[18px]"></i>
                                Editar perfil
                                </a>
                            </li>
                            <li role="presentation">
                                <a href="#tabs-empresaConfiguracion" data-te-toggle="pill" data-te-target="#tabs-empresaConfiguracion" role="tab" aria-controls="tabs-empresaConfiguracion" aria-selected="false" class="[&.active]:bg-primary/10 [&.active]:text-primary bg-transparent cursor-pointer dark:text-subtitle-dark duration-300 flex font-normal gap-[12px] items-center px-[10px] [&.active]:px-[20px] hover:px-[20px] hover:bg-primary/10 hover:text-primary py-[10px] rounded-[6px] text-[14px] text-light transition-[0.3s]">
                                <i class="uil uil-setting text-[18px]"></i>
                                <span>Configuración de empresa</span>
                                </a>
                            </li>
                            <li role="presentation">
                                <a href="#tabs-passwordSettings" data-te-toggle="pill" data-te-target="#tabs-passwordSettings" role="tab" aria-controls="tabs-passwordSettings" aria-selected="false" class="[&.active]:bg-primary/10 [&.active]:text-primary bg-transparent cursor-pointer dark:text-subtitle-dark duration-300 flex font-normal gap-[12px] items-center px-[10px] [&.active]:px-[20px] hover:px-[20px] hover:bg-primary/10 hover:text-primary py-[10px] rounded-[6px] text-[14px] text-light transition-[0.3s]">
                                <i class="uil uil-key-skeleton text-[18px]"></i>
                                <span>Actualizar contraseña</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
            <!-- End: Auhtor -->
        </div>
        <!-- End sidebar -->
        <!-- Start Content -->
        <div class="col-span-12 2xl:col-span-9">
            <!-- Author profile cover -->
            {{-- <div class="relative z-[1] bg-dark rounded-10 w-full flex mb-[25px]" data-te-ripple-init data-te-ripple-color="dark">
                <img id="profile-upload-image" class="w-full sm:min-h-[240px] sm:max-h-[240px] object-cover rounded-10" src="images/profile/cover-img.png" alt="banner">
                <div class="absolute rounded-md top-[15px] end-[15px]">
                <label id="profile-uploader" for="profile-dropzone-file" class="flex flex-col items-center justify-center px-4 py-2 transition duration-150 ease-linear border-white border-solid rounded-lg cursor-pointer border-1 xs:px-3 border-opacity-30 hover:bg-white hover:text-dark group">
                    <div class="flex flex-col items-center justify-center">
                        <p class="text-white gap-[8px] group-hover:text-dark"><i class="uil uil-camera text-[16px] text-white group-hover:text-dark"></i> Change
                            Cover</p>
                    </div>
                    <input id="profile-dropzone-file" type="file" class="hidden" />
                </label>
                </div>
            </div> --}}
            <!-- End Author profile cover -->
            <!-- Tab Content -->
            <!-- Edit Profile -->
            <div class="hidden opacity-100 transition-opacity duration-150 ease-linear data-[te-tab-active]:block" id="tabs-editProfile" role="tabpanel" aria-labelledby="tabs-editProfile-tab" data-te-tab-active>
                <div class="bg-white dark:bg-box-dark rounded-10">
                <div class="py-[18px] px-[25px] text-dark dark:text-title-dark font-medium text-[17px] border-regular dark:border-box-dark-up border-b">
                    <h1 class="mb-0 text-lg font-medium text-dark dark:text-title-dark">Editar perfil</h1>
                </div>
                <div class="px-[25px] pb-[50px] pt-[40px]">
                    <div class="grid grid-cols-12 sm:gap-[25px] gap-y-[25px] content-center">
                        <div class="col-span-12 xl:col-start-4 xl:col-span-6">
                            <form action="{{ route('admin.configuracion.profile.update') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="mb-6">
                                    <label for="name" class="block mb-2 text-sm font-medium capitalize text-dark dark:text-title-dark">Nombre:</label>
                                    <input type="text" id="name" name="name" value="{{ $user->name }}" class="w-full rounded-6 border-regular border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark focus:ring-primary focus:border-primary" placeholder="Duran Clayton" autocomplete="off" required>
                                    @error('name')
                                        <p class="mt-2 text-sm text-danger">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="mb-6">
                                    <label for="email" class="block mb-2 text-sm font-medium capitalize text-dark dark:text-title-dark">Correo electrónico:</label>
                                    <input type="email" id="email" name="email" value="{{ $user->email }}" class="w-full rounded-6 border-regular border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark focus:ring-primary focus:border-primary" placeholder="juanitop@gmail.com" autocomplete="off">
                                    @error('email')
                                        <p class="mt-2 text-sm text-danger">{{ $message }}</p>
                                    @enderror
                                </div>                            
                                <div class="static flex flex-wrap items-center gap-[10px] sm:mt-[43px] mt-[27] ">
                                    <button type="submit" class="group text-[13px] border-normal font-semibold text-white dark:text-title-dark btn-outlined h-[37px] dark:border-box-dark-up sm:px-[20px] px-[15px] rounded-6 flex items-center gap-[5px] leading-[22px] hover:text-white hover:bg-primary-hbr bg-primary transition duration-300" data-te-ripple-init="" data-te-ripple-color="light">
                                        Actualizar perfil
                                    </button>
                                </div>
                            </form>
                            
                        </div>
                    </div>
                </div>
                </div>
            </div>
            <!-- end Edit Profile -->
            <!-- timeline -->
            <div class="hidden opacity-100 transition-opacity duration-150 ease-linear data-[te-tab-active]:block" id="tabs-empresaConfiguracion" role="tabpanel" aria-labelledby="tabs-empresaConfiguracion-tab">
                <div class="bg-white dark:bg-box-dark rounded-10">
                <div class="py-[18px] px-[25px] text-dark dark:text-title-dark font-medium text-[17px] border-regular dark:border-box-dark-up border-b">
                    <h1 class="mb-0 text-lg font-medium text-dark dark:text-title-dark">Configuración de empresa</h1>
                    <span class="mb-0.5 text-light dark:text-subtitle-dark text-13 font-normal">Actualiza los datos de tu empresa.</span>
                </div>
                <div class="px-[25px] pb-[50px] pt-[40px]">
                    <div class="grid grid-cols-12 sm:gap-[25px] gap-y-[25px] content-center">
                        <div class="col-span-12 xl:col-start-4 xl:col-span-6">
                            <form action="{{ route('admin.configuracion.empresa.update') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="mb-6">
                                    <label for="nombre" class="block mb-2 text-sm font-medium capitalize text-dark dark:text-title-dark">Nombre de la empresa:</label>
                                    <input type="text" id="nombre" name="nombre" value="{{ $empresa->nombre }}" class="w-full rounded-6 border-regular border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark focus:ring-primary focus:border-primary" placeholder="Google" autocomplete="off" required>
                                    @error('nombre') <span class="text-danger text-md">{{ $message }}</span> @enderror
                                </div>
                                <div class="mb-6">
                                    <label for="nit" class="block mb-2 text-sm font-medium capitalize text-dark dark:text-title-dark">NIT:</label>
                                    <input type="text" id="nit" name="nit" value="{{ $empresa->nit }}" class="w-full rounded-6 border-regular border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark focus:ring-primary focus:border-primary" placeholder="900000000-0" autocomplete="off" required>
                                    @error('nit') <span class="text-danger text-md">{{ $message }}</span> @enderror
                                </div>
                                <div class="mb-6">
                                    <label for="direccion" class="block mb-2 text-sm font-medium capitalize text-dark dark:text-title-dark">Dirección de la empresa:</label>
                                    <input type="text" id="direccion" name="direccion" value="{{ $empresa->direccion }}" class="w-full rounded-6 border-regular border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark focus:ring-primary focus:border-primary" placeholder="Cra 23 # 10 29" autocomplete="off" required>
                                    @error('direccion') <span class="text-danger text-md">{{ $message }}</span> @enderror
                                </div>
                                <div class="mb-6">
                                    <label for="telefono" class="block mb-2 text-sm font-medium capitalize text-dark dark:text-title-dark">Telefono de la empresa:</label>
                                    <input type="tel" id="telefono" name="telefono" value="{{ $empresa->telefono }}" class="w-full rounded-6 border-regular border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark focus:ring-primary focus:border-primary" placeholder="3102093948" autocomplete="off" required>
                                    @error('telefono') <span class="text-danger text-md">{{ $message }}</span> @enderror
                                </div>
                                <div class="mb-6">
                                    <label for="correo" class="block mb-2 text-sm font-medium capitalize text-dark dark:text-title-dark">Correo electrónico:</label>
                                    <input type="email" id="correo" name="correo" value="{{ $empresa->correo }}" class="w-full rounded-6 border-regular border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark focus:ring-primary focus:border-primary" placeholder="empresa@gmail.com" autocomplete="off" required>
                                    @error('correo') <span class="text-danger text-md">{{ $message }}</span> @enderror
                                </div>
                                @livewire('logo', ['empresa' => $empresa])
                                <div class="static flex flex-wrap items-center gap-[10px] sm:mt-[43px] mt-[27px] ">
                                    <button type="submit" class="group text-[13px] border-normal font-semibold text-white dark:text-title-dark btn-outlined h-[37px] dark:border-box-dark-up sm:px-[20px] px-[15px] rounded-6 flex items-center gap-[5px] leading-[22px] hover:text-white hover:bg-primary-hbr bg-primary transition duration-300" data-te-ripple-init="" data-te-ripple-color="light">
                                        Actualizar datos de empresa.
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                </div>
            </div>
            <!-- end timeline -->
            <!-- activity -->
            <div class="hidden opacity-100 transition-opacity duration-150 ease-linear data-[te-tab-active]:block" id="tabs-passwordSettings" role="tabpanel" aria-labelledby="tabs-passwordSettings-tab">
                <div class="bg-white dark:bg-box-dark rounded-10">
                <div class="py-[18px] px-[25px] text-dark dark:text-title-dark font-medium text-[17px] border-regular dark:border-box-dark-up border-b">
                    <h1 class="mb-0 text-lg font-medium text-dark dark:text-title-dark">Cambiar contraseña</h1>
                </div>
                <div class="px-[25px] pb-[50px] pt-[40px]">
                    <div class="grid grid-cols-12 sm:gap-[25px] gap-y-[25px] content-center">
                        <div class="col-span-12 xl:col-start-4 xl:col-span-6">
                            <form action="{{ route('admin.configuracion.password.update') }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="mb-6">
                                    <label for="current_password" class="block mb-2 text-sm font-medium capitalize text-dark dark:text-title-dark">Contraseña antigua:</label>
                                    <div class="relative w-full">
                                        <div class="absolute inset-y-0 end-0 flex items-center px-[15px]">
                                            <input class="hidden js-password-toggle" id="toggle" type="checkbox" autocompleted="">
                                            <label class=" rounded cursor-pointer text-light text-[15px] js-password-label dark:text-subtitle-dark" for="toggle"><i class="uil uil-eye-slash"></i></label>
                                        </div>
                                        <input type="password" value="{{ old('current_password') }}" id="current_password" name="current_password" class="js-password w-full rounded-6 border-regular border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark focus:ring-primary focus:border-primary" placeholder="Ingresa la contraseña anterior" autocomplete="off" required>                                      
                                    </div> 
                                    @error('current_password')
                                        <p class="mt-2 text-sm text-danger">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="mb-6">
                                    <label for="password" class="block mb-2 text-sm font-medium capitalize text-dark dark:text-title-dark">Nueva contraseña:</label>
                                    <div class="relative w-full">
                                        <div class="absolute inset-y-0 end-0 flex items-center px-[15px]">
                                            <input class="hidden js-password-toggle" id="toggle" type="checkbox" autocompleted="">
                                            <label class=" rounded cursor-pointer text-light text-[15px] js-password-label dark:text-subtitle-dark" for="toggle"><i class="uil uil-eye-slash"></i></label>
                                        </div>
                                        <input type="password" value="{{ old('password') }}" id="password" name="password" class="js-password w-full rounded-6 border-regular border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark focus:ring-primary focus:border-primary" placeholder="Ingresa la nueva contraseña" autocomplete="off">                                      
                                    </div>
                                    <p class="mt-[14px] text-light dark:text-subtitle-dark text-[13px]">
                                        Mínimo 8 caracteres</p>
                                    @error('password')
                                        <p class="mt-2 text-sm text-danger">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="mb-6">
                                    <label for="password_confirmation" class="block mb-2 text-sm font-medium capitalize text-dark dark:text-title-dark">Confirmar contraseña:</label>
                                    <div class="relative w-full">
                                        <div class="absolute inset-y-0 end-0 flex items-center px-[15px]">
                                            <input class="hidden js-password-toggle" id="toggle" type="checkbox" autocompleted="">
                                            <label class=" rounded cursor-pointer text-light text-[15px] js-password-label dark:text-subtitle-dark" for="toggle"><i class="uil uil-eye-slash"></i></label>
                                        </div>
                                        <input type="password" value="{{ old('password_confirmation') }}" id="password_confirmation" name="password_confirmation" class="js-password w-full rounded-6 border-regular border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark focus:ring-primary focus:border-primary" placeholder="Por favor confirma la contraseña" autocomplete="off">
                                    </div>
                                </div>
                                <div class="static flex flex-wrap items-center gap-[10px] sm:mt-[43px] mt-[27] ">
                                    <button type="submit" class="group text-[13px] border-normal font-semibold text-white dark:text-title-dark btn-outlined h-[37px] dark:border-box-dark-up sm:px-[20px] px-[15px] rounded-6 flex items-center gap-[5px] leading-[22px] hover:text-white hover:bg-primary-hbr bg-primary transition duration-300" data-te-ripple-init="" data-te-ripple-color="light">
                                        Actualizar contraseña
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                </div>
            </div>
            <!-- end activity -->
            <!-- End: Tab Content -->
        </div>
        <!-- End Content -->
    </div>
    @push('js')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Obtener el tab de la sesión
        const activeTab = '{{ session('tab', 'editProfile') }}';
        
        // Mapeo de tabs
        const tabMapping = {
            'editProfile': 'editProfile',
            'empresaConfiguracion': 'empresaConfiguracion',
            'passwordSettings': 'passwordSettings'
        };
        
        // Obtener el nombre del tab correcto
        const tabName = tabMapping[activeTab] || 'editProfile';
        
        // Obtener el elemento tab
        const tab = document.querySelector(`[data-te-target="#tabs-${tabName}"]`);
        
        if (tab) {
            // Activar el tab
            const tabInstance = new te.Tab(tab);
            tabInstance.show();
            
            // Remover la clase active de todos los tabs
            document.querySelectorAll('[data-te-toggle="pill"]').forEach(t => {
                t.classList.remove('active');
                t.setAttribute('aria-selected', 'false');
            });
            
            // Agregar la clase active al tab actual
            tab.classList.add('active');
            tab.setAttribute('aria-selected', 'true');
        }
    });
    </script>
    @endpush
</x-admin-layout>