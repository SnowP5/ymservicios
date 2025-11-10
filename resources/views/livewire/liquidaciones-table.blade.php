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
                                    Fecha
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Domiciliario
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Total de Servicios
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Total Efectivo
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Total Transferencia
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Servicio a Credito
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Le debe al Cliente
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    El cliente te debe
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Comisión
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Multa
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Saldo a Pagar
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($servicios as $servicio)
                                <tr class="group">
                                    <td class="ps-[20px] py-[12px] font-normal capitalize text-[14px] text-dark dark:text-title-dark border-none group-hover:bg-transparent">
                                        {{ \Carbon\Carbon::createFromFormat('M', $servicio->periodo)->translatedFormat('F') }}
                                    </td>
                                    <td class="ps-[20px] py-[12px] font-normal capitalize text-[14px] text-dark dark:text-title-dark border-none group-hover:bg-transparent">
                                        {{ $servicio->correo }}
                                    </td>
                                    <td class="ps-[20px] py-[12px] font-normal capitalize text-[14px] text-dark dark:text-title-dark border-none group-hover:bg-transparent">
                                        {{ $servicio->total_pedidos }}
                                    </td>
                                    <td class="ps-[20px] py-[12px] font-normal capitalize text-[14px] text-dark dark:text-title-dark border-none group-hover:bg-transparent">
                                        {{ '$' . number_format($servicio->total_efectivo) }}
                                    </td>
                                    <td class="ps-[20px] py-[12px] font-normal capitalize text-[14px] text-dark dark:text-title-dark border-none group-hover:bg-transparent">
                                        {{ '$' . number_format($servicio->total_consignacion) }}
                                    </td>
                                    <td class="ps-[20px] py-[12px] font-normal capitalize text-[14px] text-dark dark:text-title-dark border-none group-hover:bg-transparent">
                                        {{ '$' . number_format($servicio->servicio_credito) }}
                                    </td>
                                    <td class="ps-[20px] py-[12px] font-normal capitalize text-[14px] text-dark dark:text-title-dark border-none group-hover:bg-transparent">
                                        {{ '$' . number_format($servicio->deuda_cliente)  }}
                                    </td>
                                    <td class="ps-[20px] py-[12px] font-normal capitalize text-[14px] text-dark dark:text-title-dark border-none group-hover:bg-transparent">
                                        {{ '$' . number_format($servicio->cliente_deuda) }}
                                    </td>
                                    <td class="ps-[20px] py-[12px] font-normal capitalize text-[14px] text-dark dark:text-title-dark border-none group-hover:bg-transparent">
                                        {{ '$' . number_format(
                                            ($servicio->total_efectivo + $servicio->total_consignacion + $servicio->servicio_credito)*0.20) }}
                                    </td>
                                    <td class="ps-[20px] py-[12px] font-normal capitalize text-[14px] text-dark dark:text-title-dark border-none group-hover:bg-transparent">
                                        {{ '$' . number_format($servicio->multa_total) }}
                                    </td>
                                    <td class="ps-[20px] py-[12px] font-normal capitalize text-[14px] text-dark dark:text-title-dark border-none group-hover:bg-transparent">
                                        {{ '$' . number_format((
                                            ($servicio->total_efectivo + $servicio->total_consignacion + $servicio->servicio_credito + $servicio->deuda_cliente) - (($servicio->total_efectivo + $servicio->total_consignacion + $servicio->servicio_credito)*0.20)- $servicio->cliente_deuda)) }}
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
                                    #
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Fecha
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    N de factura
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Empresa
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Concepto
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Descripción
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-4 py-[17px] text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden sticky top-0 capitalize z-[1]">
                                    Valor
                                </th>
                                <th class="bg-regularBG dark:bg-box-dark-up px-[25px] py-[17px] text-end text-dark dark:text-title-dark text-[16px] font-medium border-none before:hidden rounded-e-[10px] sticky top-0 capitalize z-[1]">
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="8" class="text-center py-4 text-gray-500">
                                    No se encontraron gastos.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            @endif
      </div>
   </div>
</div>
