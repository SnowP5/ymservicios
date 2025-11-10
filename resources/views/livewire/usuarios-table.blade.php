<div class="grid grid-cols-12 sm:gap-x-[25px] gap-y-[25px]">
   <div class="col-span-12">
      <div class="bg-white dark:bg-box-dark m-0 p-0 rounded-10 relative mb-[25px] w-full py-[30px] px-[25px] flex flex-col gap-x-[15px] lg:gap-y-[25px] gap-y-[15px]">

            {{-- BOTONERA --}}
            <div class="text-[17px] flex items-center 3xl:justify-between max-3xl:flex-col justify-center gap-x-[30px] gap-y-[15px]">
                <div class="flex items-center gap-x-[20px] gap-y-[15px] max-md:flex-col max-md:flex-wrap">
                    <div class="flex items-center bg-regular rounded-[20px] dark:bg-box-dark-up h-[40px] 4xl:w-[350px] w-full px-[25px]">
                        <input wire:model.live="search" type="text" name="search" placeholder="Buscar..." class="bg-only-transparent text-[14px] w-full h-[40px] pe-[15px] py-[10px] outline-none border-none text-light dark:text-subtitle-dark placeholder:text-light dark:placeholder:text-subtitle-dark search-close-icon:appearance-none search-close-icon:w-[20px] search-close-icon:h-[23px] search-close-icon:bg-[url(images/svg/x.svg)] search-close-icon:cursor-pointer ">
                        <i class="uil uil-search text-light-extra dark:text-subtitle-dark"></i>
                    </div>
                </div>
                <div class="flex items-center gap-x-[10px] gap-y-[5px]">
                    <a href="{{ route('admin.usuarios.create') }}" type="button" class="flex items-center px-[14px] text-sm text-white rounded-md font-semibold bg-primary border-primary h-10 gap-[6px] transition-[0.3s]">
                        <i class="uil uil-plus"></i>
                        <span class="m-0">Nuevo usuario</span>
                    </a>
                </div>
            </div>

        @if ($usuarios->count())

            {{-- TABLA  --}}
            <div class="max-h-[455px] pb-[15px] scrollbar overflow-y-auto">
                <table class="min-w-full text-sm font-light text-left whitespace-nowrap">
                    <thead>
                        <tr class="whitespace-nowrap">
                            <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                #
                            </th>
                            <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                Nombre
                            </th>
                            <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                Correo electrónico
                            </th>
                            <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                Rol
                            </th>
                            <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                Estado
                            </th>
                            <th class="bg-regularBG dark:bg-box-dark-up px-[25px] py-[17px] text-end text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden rounded-e-[10px] sticky top-0 capitalize z-[1]">
                                Acciones
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($usuarios as $usuario)
                            <tr class="group">
                                <td class="ps-[20px] py-[12px] font-normal last:text-end capitalize text-[14px] text-dark dark:text-title-dark border-none group-hover:bg-transparent">
                                    {{ $usuarios->firstItem() + $loop->index }}
                                </td>
                                <td class="ps-[20px] py-[12px] font-normal capitalize text-[14px] text-dark dark:text-title-dark border-none group-hover:bg-transparent">
                                    {{ $usuario->name }}
                                </td>
                                <td class="ps-[20px] py-[12px] font-normal capitalize text-[14px] text-dark dark:text-title-dark border-none group-hover:bg-transparent">
                                    {{ $usuario->email }}
                                </td>
                                <td class="ps-[20px] py-[12px] font-normal capitalize text-[14px] text-dark dark:text-title-dark border-none group-hover:bg-transparent">
                                    <div class="flex gap-1 flex-wrap">
                                        @forelse($usuario->roles as $role)
                                            <span class="px-2 py-1 text-xs font-medium rounded bg-primary/10 text-primary">
                                                {{ $role->name }}
                                            </span>
                                        @empty
                                            <span class="text-gray-400 text-xs">Sin rol</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="ps-[20px] py-[12px] font-normal capitalize text-[14px] text-dark dark:text-title-dark border-none group-hover:bg-transparent">
                                    <button
                                        wire:click="toggleStatus({{ $usuario->id }})"
                                        class="px-3 py-1 text-xs font-semibold rounded-full transition
                                               {{ $usuario->is_active ? 'bg-success/10 capitalize font-medium inline-flex items-center justify-center min-h-[24px] px-10 rounded-[15px] text-success text-md' : 'bg-danger/10 capitalize font-medium inline-flex items-center justify-center min-h-[24px] px-3 rounded-[15px] text-danger text-md' }}">
                                            {{ $usuario->is_active ? 'Activo' : 'Bloqueado' }}
                                    </button>
                                </td>
                                <td class="ps-[20px] pe-[25px] py-[12px] font-normal last:text-end capitalize text-[14px] text-dark dark:text-title-dark border-none group-hover:bg-transparent rounded-e-[4px]">
                                    <div class="text-light dark:text-subtitle-dark text-[19px]  flex items-center justify-end p-0 m-0 gap-[20px]">
                                       <a href="{{ route('admin.usuarios.edit', $usuario) }}" type="button" class="cursor-pointer edit-task-title uil uil-edit-alt hover:text-info"></a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- PAGINACION  Y TOTALES --}}
            <div class="flex items-center justify-between border-t border-gray-200 px-2 py-2">
                <div class="flex items-center space-x-2">
                    <label for="perPage" class="text-gray-600 text-sm">Filas por página:</label>
                    <select wire:model.live="perPage" id="perPage"
                        class="border border-gray-300 rounded px-2 py-1 text-sm outline-none">
                        @foreach($perPageOptions as $option)
                            <option value="{{ $option }}">{{ $option }}</option>
                        @endforeach
                    </select>
                    <span class="text-gray-600 text-sm">
                        {{ $usuarios->firstItem() }} - {{ $usuarios->lastItem() }} de {{ $usuarios->total() }}
                    </span>
                </div>
                {{-- Coloca aquí la paginación custom --}}
                <div>
                    {{ $usuarios->links('vendor.pagination.datatable-pagination') }}
                </div>
            </div>

        @else

            <div class="flex items-center p-4 text-sm text-blue-800 rounded-lg bg-blue-50 dark:bg-gray-800 dark:text-blue-400" role="alert">
                <svg class="shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
                </svg>
                <span class="sr-only">Info</span>
                <div>
                    <span class="font-medium">Alerta!</span> Todavía no hay usuarios registrados.
                </div>
            </div>

        @endif
      </div>
   </div>
</div>