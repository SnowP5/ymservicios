<div class="grid grid-cols-12 sm:gap-x-[25px] gap-y-[25px]">
   <div class="col-span-12">
      <div class="bg-white dark:bg-box-dark m-0 p-0 rounded-10 relative mb-[25px] w-full py-[30px] px-[25px] flex flex-col gap-x-[15px] lg:gap-y-[25px] gap-y-[15px]">

            {{-- BOTONERA --}}
            <div class="text-[17px] flex items-center 3xl:justify-between max-3xl:flex-col justify-center gap-x-[30px] gap-y-[15px] sm:mt-[30px] mt-[15px]">
               <div class="flex items-center gap-x-[20px] gap-y-[15px] max-md:flex-col max-md:flex-wrap">
                    <div class="flex items-center bg-regular rounded-[20px] dark:bg-box-dark-up h-[40px] 4xl:w-[350px] w-full px-[25px]">
                        <input wire:model.live="search" type="text" name="search" placeholder="Buscar..." class="bg-only-transparent text-[14px] w-full h-[40px] pe-[15px] py-[10px] outline-none border-none text-light dark:text-subtitle-dark placeholder:text-light dark:placeholder:text-subtitle-dark search-close-icon:appearance-none search-close-icon:w-[20px] search-close-icon:h-[23px] search-close-icon:bg-[url(images/svg/x.svg)] search-close-icon:cursor-pointer ">
                        <i class="uil uil-search text-light-extra dark:text-subtitle-dark"></i>
                    </div>
                </div>
               <div class="flex items-center gap-x-[20px] gap-y-[10px]">

                    <div class="relative inline-block">
                        <!-- Botón de filtros -->
                        <button type="button"
                            wire:click="$toggle('showFilters')"
                            class="border px-2 py-1 rounded flex items-center gap-2 hover:bg-gray-100 transition ">
                            <span class="text-base">Filtros</span>
                            @if($activeFilters > 0)
                                <span class="flex items-center justify-center px-4 h-10 text-sm rounded-md font-semibold border border-gray-300 bg-white text-gray-800 gap-2 transition hover:bg-gray-100">{{ $activeFilters }}</span>
                            @endif
                            <svg class="-mr-1 ml-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                            </svg>
                        </button>

                        @if($showFilters)
                            <div class="absolute right-0 mt-2 w-72 z-30 bg-white shadow-lg rounded-2xl p-4 border border-gray-200">
                                <button type="button" wire:click="$set('showFilters', false)" class="absolute right-3 top-3 text-lg text-gray-500">&times;</button>
                                <div class="font-bold mb-4">Filtros</div>
                                
                                <div class="mb-4">
                                    <label class="font-semibold">Fecha inicio</label>
                                    <input type="date" wire:model="fecha_inicio" class="border px-2 py-1 rounded w-full text-xs" placeholder="dd / mm / aaaa">
                                </div>
                                <div class="mb-4">
                                    <label class="font-semibold">Fecha fin</label>
                                    <input type="date" wire:model="fecha_fin" class="border px-2 py-1 rounded w-full text-xs" placeholder="dd / mm / aaaa">
                                </div>
                                
                                <!-- Botón Buscar para fechas -->
                                <div class="mb-4 flex justify-end">
                                    <button type="button" wire:click="filtrarPorFechas"
                                        class="text-xs px-4 py-2 rounded bg-primary text-white hover:bg-primary-dark">
                                        Buscar
                                    </button>
                                </div>

                                <!-- Línea separadora -->
                                <hr class="my-3 border-t border-gray-300">

                                {{-- <div class="mb-4">
                                    <label class="font-semibold">Concepto</label>
                                    <select wire:model.live="filter_concepto" class="border px-2 py-1 rounded w-full text-xs">
                                        <option value="">Todos</option>
                                        @foreach($this->conceptosFiltro as $concepto)
                                            <option value="{{ $concepto->id }}">{{ $concepto->name }}</option>
                                        @endforeach
                                    </select>
                                </div> --}}

                                <!-- Botón Limpiar filtros -->
                                <div class="flex justify-end">
                                    <button type="button"
                                        wire:click="resetFilters"
                                        class="text-xs px-4 py-2 rounded bg-gray-200 hover:bg-gray-300">
                                        Limpiar filtros
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>
               </div>
            </div>

            @if ($servicios->count())

                {{-- TABLA  --}}
                <div class="max-h-[455px] pb-[15px] scrollbar overflow-y-auto">
                    <table class="min-w-full text-sm font-light text-left whitespace-nowrap">
                        <thead>
                            <tr class="whitespace-nowrap">
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Fecha y Hora
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Domiciliario
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Cliente Credito
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Nombre del Cliente
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Forma de Pago
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Valor del servicio
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Comisión Domiciliario
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Multas
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-[25px] py-[17px] text-end text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden rounded-e-[10px] sticky top-0 capitalize z-[1]">
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($servicios as $servicio)
                                <tr class="group">
                                    <td class="ps-[20px] py-[12px] font-normal capitalize text-[14px] text-dark dark:text-title-dark border-none group-hover:bg-transparent">
                                        {{ \Carbon\Carbon::parse($servicio->fecha_servicio)->format('d-m-Y H:i') }}
                                    </td>
                                    <td class="ps-[20px] py-[12px] font-normal capitalize text-[14px] text-dark dark:text-title-dark border-none group-hover:bg-transparent">
                                        {{ $servicio->correo }}
                                    </td>
                                    <td class="ps-[20px] py-[12px] font-normal capitalize text-[14px] text-dark dark:text-title-dark border-none group-hover:bg-transparent">
                                        {{ $servicio->client->name ?? '' }}
                                    </td>
                                    <td class="ps-[20px] py-[12px] font-normal capitalize text-[14px] text-dark dark:text-title-dark border-none group-hover:bg-transparent">
                                        {{ $servicio->nombre_cliente }}
                                    </td>
                                    <td class="ps-[20px] py-[12px] font-normal capitalize text-[14px] text-dark dark:text-title-dark border-none group-hover:bg-transparent">
                                        {{ $servicio->forma_pago }}
                                    </td>
                                    <td class="ps-[20px] py-[12px] font-normal capitalize text-[14px] text-dark dark:text-title-dark border-none group-hover:bg-transparent">
                                        {{ '$' . number_format($servicio->valor_servicio) }}
                                    </td>
                                    <td class="ps-[20px] py-[12px] font-normal capitalize text-[14px] text-dark dark:text-title-dark border-none group-hover:bg-transparent">
                                        {{ '$' . number_format($servicio->valor_servicio * 0.20) }}
                                    </td>
                                    <td class="ps-[20px] py-[12px] font-normal capitalize text-[14px] text-dark dark:text-title-dark border-none group-hover:bg-transparent">
                                        {{ '$' . number_format($servicio->multa) }}
                                    </td>
                                    <td class="ps-[20px] pe-[25px] py-[12px] font-normal last:text-end capitalize text-[14px] text-dark dark:text-title-dark border-none group-hover:bg-transparent rounded-e-[4px]">
                                        <div class="text-light dark:text-subtitle-dark text-[19px]  flex items-center justify-end p-0 m-0 gap-[20px]">
                                        <a href="{{ route('admin.servicios.edit', $servicio) }}" type="button" class="cursor-pointer edit-task-title uil uil-edit-alt hover:text-info"></a>
                                        {{-- Ver comprobante en nueva pestaña (public/comprobantes/{archivo}) --}}
                                        @if(!empty($servicio->comprobante_pago) && file_exists(public_path($servicio->comprobante)))
                                            <button type="button"
                                                    data-te-toggle="modal" data-te-target="#comprobanteModal"
                                                    class="cursor-pointer uil uil-eye hover:text-info bg-transparent border-0 p-0"
                                                    title="Ver comprobante"></button>
                                        @else
                                            <span class="opacity-40 cursor-not-allowed uil uil-eye" title="Sin comprobante"></span>
                                        @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- Modal para ver comprobante -->
                <div data-te-modal-init class="fixed left-0 top-0 z-[1055] hidden h-full w-full overflow-y-auto overflow-x-hidden outline-none" id="comprobanteModal" tabindex="-1" aria-labelledby="comprobanteModalLabel" aria-hidden="true">
                    <div data-te-modal-dialog-ref class="pointer-events-none relative w-auto translate-y-[-50px] opacity-0 transition-all duration-300 ease-in-out min-[576px]:mx-auto min-[576px]:mt-7 min-[576px]:max-w-[500px]">
                        <div class="min-[576px]:shadow-[0_0.5rem_1rem_rgba(#000, 0.15)] pointer-events-auto relative flex w-full flex-col rounded-md border-none bg-white bg-clip-padding text-current shadow-lg outline-none dark:bg-neutral-600">
                            <div class="flex items-center justify-between flex-shrink-0 p-4 border-b border-opacity-100 rounded-t-md border-regular dark:border-box-dark-up">
                            <!--Modal title-->
                            {{-- <h5 class="text-xl font-medium leading-normal text-neutral-800 dark:text-neutral-200" id="exampleModalLabel">
                                Basic title
                            </h5> --}}
                            <!--Close button-->
                            <button type="button" class="box-content border-none rounded-none hover:no-underline hover:opacity-75 focus:opacity-100 focus:shadow-none focus:outline-none" data-te-modal-dismiss aria-label="Close">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-dark dark:text-title-dark">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                            </div>

                            <!--Modal body-->
                            <div class="relative flex-auto p-4" data-te-modal-body-ref>
                                <img style="display:block; margin:0 auto; max-width:60%; max-height:80vh; width:auto; height:auto; object-fit:contain; border-radius:0.375rem; box-shadow:0 1px 2px rgba(0,0,0,0.05);" src="{{ Storage::url($servicio->comprobante_pago) }}" alt="">
                            </div>

                            <!--Modal footer-->
                            <div class="flex flex-wrap items-center justify-end flex-shrink-0 gap-2 p-4 border-t-2 border-b border-opacity-100 rounded-b-md border-regular dark:border-box-dark-up">
                                <button type="button" class="ml-1 inline-block rounded bg-secondary px-6 pb-2 pt-2.5 text-14 font-medium capitalize leading-normal text-white  transition duration-150 ease-in-out hover:bg-primary-600 hover:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] focus:bg-primary-600 focus:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] focus:outline-none focus:ring-0 active:bg-primary-700 active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] dark:shadow-[0_4px_9px_-4px_rgba(59,113,202,0.5)] dark:hover:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] dark:focus:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] dark:active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)]" data-te-modal-dismiss data-te-ripple-init data-te-ripple-color="light">
                                    Salir
                                </button>
                            </div>
                        </div>
                    </div>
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
                            {{ $servicios->firstItem() }} - {{ $servicios->lastItem() }} de {{ $servicios->total() }}
                        </span>
                    </div>
                    {{-- Coloca aquí la paginación custom --}}
                    <div>
                        {{ $servicios->links('vendor.pagination.datatable-pagination') }}
                    </div>
                </div>

            @else

                <div class="max-h-[455px] pb-[15px] scrollbar overflow-y-auto">
                    <table class="min-w-full text-sm font-light text-left whitespace-nowrap">
                        <thead>
                            <tr class="whitespace-nowrap">
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Fecha y Hora
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Domiciliario
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Cliente Credito
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Nombre del Cliente
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Forma de Pago
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Valor del servicio
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Comisión Domiciliario
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Multas
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-[25px] py-[17px] text-end text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden rounded-e-[10px] sticky top-0 capitalize z-[1]">
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="8" class="text-center py-4 text-gray-500">
                                    No se encontraron datos.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            @endif
      </div>
   </div>
</div>

