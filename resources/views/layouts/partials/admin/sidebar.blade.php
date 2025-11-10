@php
    $links = [
        [
            'name' => 'Dashboard', 
            'icon' => 'uil uil-apps', 
            'route' => route('admin.dashboard'), 
            'active' => request()->routeIs('admin.dashboard')
        ],
        [
            //Clientes a credito
            'name' => 'Clientes', 
            'icon' => 'uil uil-user', 
            'route' => route('admin.clients.index'), 
            'active' => request()->routeIs('admin.clients.*')
        ],
        [
            //Servicios
            'name' => 'Servicios', 
            'icon' => 'uil uil-package', 
            'route' => route('admin.servicios.index'), 
            'active' => request()->routeIs('admin.servicios.*')
        ],
        [
            //Gastos
            'name' => 'Gastos', 
            'icon' => 'uil uil-money-bill-stack', 
            'route' => route('admin.gastos.index'), 
            'active' => request()->routeIs('admin.gastos.*')
        ],
        [
            //Liquidaciones
            'name' => 'Liquidaciones', 
            'icon' => 'uil uil-money-bill', 
            'route' => route('admin.liquidaciones.index'), 
            'active' => request()->routeIs('admin.liquidaciones.*')
        ],
        [
            //Usuarios
            'name' => 'Usuarios',
            'icon' => 'uil uil-user',
            'route' => route('admin.usuarios.index'),
            'active' => request()->routeIs('admin.usuarios.*')
        ],

    ];
@endphp

<aside id="asideBar" class="asidebar dark:bg-box-dark fixed start-0 top-0 z-[1035] h-screen overflow-hidden bg-white  xl:[&.collapsed]:!w-[80px] [&.collapsed]:!w-[250px] !transition-all !duration-[0.2s] ease-linear delay-[0s] !w-0 xl:[&.collapsed>.logo-wrapper]:w-[80px]">
    <div class="flex w-[280px] border-e border-[#edf2f9] dark:border-box-dark-up logo-wrapper items-center h-[71px] dark:bg-box-dark-up max-xl:hidden">
        <a href="index.html" class="block text-center">
        <div class="logo-full">
            <img class="ps-[27px] dark:hidden" src="{{ asset('logoicon.png') }}" alt="Logo">
            <img class="ps-[27px] hidden dark:block" src="{{ asset('logoicon.png') }}" alt="Logo">
        </div>
        <div class="hidden logo-fold">
            <img class="p-[27px] max-w-[80px]" src="{{ asset('logoicon.png') }}" alt="Logo">
        </div>
        </a>
    </div>
    <nav id="navBar" class="navBar dark:bg-box-dark start-0 max-xl:top-[80px] z-[1035] h-full overflow-y-auto bg-white xl:!w-[280px] xl:[&.collapsed]:!w-[80px] [&.collapsed]:!w-[250px] xl:[&.TopCollapsed]:!w-[0px] [&.TopCollapsed]:!w-[250px] !transition-all !duration-[0.2s] ease-linear delay-[0s] !w-0 pb-[100px] scrollbar xl:[&.collapsed]:ps-[7px] relative">
        <ul class="relative m-0 list-none px-[0.2rem] ">
            @foreach ($links as $link)
                <li class="relative">
                    <a href="{{ $link['route'] }}" class="rounded-e-[20px] hover:bg-primary/10 focus:bg-primary/10 active:bg-primary/10 dark:text-subtitle-dark flex h-12 cursor-pointer items-center gap-[16px] truncate px-6 py-4 text-[14px] font-medium text-body outline-none transition duration-300 ease-linear hover:text-primary dark:hover:text-title-dark hover:outline-none focus:text-primary dark:focus:text-title-dark focus:outline-none active:text-primary active:outline-none [&.active]:text-primary dark:[&.active]:text-title-dark  motion-reduce:transition-none dark:hover:bg-box-dark-up dark:focus:bg-box-dark-up dark:active:bg-box-dark-up group capitalize ">
                        <span class="nav-icon dark:text-subtitle-dark text-[18px] text-light-extra group-hover:text-current group-[&.active]:text-current group-focus:text-current">
                            <i class="{{ $link['icon'] }}"></i>
                        </span>
                        <span class="capitalize title">{{ $link['name'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>
</aside>