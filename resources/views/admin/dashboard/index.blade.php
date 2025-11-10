<x-admin-layout :breadcrumb="[
    [
        'name' => 'Dashboard'
    ],

]">
<div class="col-span-12">
    <div class="grid grid-cols-12 gap-[25px]">
        <div class="col-span-12">
            <div class="bg-box-dark xl:px-[37px] px-[30px] md:py-[37px] pt-[30px] pb-[15px] rounded-10">
                <div class="grid grid-cols-12 gap-5">
                    <div class="col-span-12 md:col-span-6">
                        <div class="flex justify-center">
                            <div class="flex-[1_1_auto]">
                                <h1 class="text-white dark:text-title-dark text-[30px] font-semibold leading-[1.2666666667]">Hey {{ Auth::user()->name }}!
                            Bienvenido al Tablero</h1>
                                <p class="mt-[14px] mb-[22px] text-[16px] text-white/[.9] dark:text-subtitle-dark leading-[1.6875]">Aquí puedes administrar todos los aspectos de tu aplicación.</p>
                            </div>
                        </div>
                    </div>
                    {{-- <div class="col-span-12 md:col-span-6">
                        <img class="max-h-[288px] object-contain md:ms-auto" src="{{ Storage::url($empresa->logo) }}" alt="img">
                    </div> --}}
                </div>
            </div>
        </div>
        <div class="col-span-12 2xl:col-span-6">
            <div class="bg-white dark:bg-box-dark m-0 p-0 text-body dark:text-subtitle-dark text-[15px] rounded-10 relative">
                <div class="px-[25px] text-dark dark:text-title-dark font-medium text-[17px] flex flex-wrap items-center justify-between max-sm:flex-col max-sm:h-auto max-sm:mb-[15px]">
                    <h2 class="mb-0 inline-flex items-center py-[16px] max-sm:pb-[5px] overflow-hidden whitespace-nowrap text-ellipsis text-[18px] font-semibold text-dark dark:text-title-dark capitalize">
                        SERVICIOS
                    </h2>
                </div>
                <div class="p-[25px] pt-0">
                    <div id="month" role="tabpanel" class="opacity-100 transition-opacity duration-150 ease-linear data-[te-tab-active]:block">
                        <div dir="ltr" class="salesGrowthMonth"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-span-12 2xl:col-span-6">
            <div class="bg-white dark:bg-box-dark m-0 p-0 text-body dark:text-subtitle-dark text-[15px] rounded-10 relative">
                <div class="px-[25px] text-dark dark:text-title-dark font-medium text-[17px] flex flex-wrap items-center justify-between max-sm:flex-col max-sm:h-auto max-sm:mb-[15px]">
                    <h2 class="mb-0 inline-flex items-center py-[16px] max-sm:pb-[5px] overflow-hidden whitespace-nowrap text-ellipsis text-[18px] font-semibold text-dark dark:text-title-dark capitalize">
                        FORMAS DE PAGO
                    </h2>
                </div>
                <div class="p-[25px] pt-0">
                    <div id="formasPagoChart" role="tabpanel" class="opacity-100 transition-opacity duration-150 ease-linear data-[te-tab-active]:block">
                        <div dir="ltr" class="salesGrowthMonth" ></div>
                    </div>
                    <div class="flex justify-between items-center px-[15px] min-h-[76px] bg-regularBG dark:bg-white/10 rounded-[8px] mb-0 -mt-10">
                        <div class="text-center py-[5px] px-[15px]">
                            <strong class="font-semibold text-[18px] text-dark dark:text-title-dark inline-flex" id="series1Month">${{ number_format($montosPago[0] ?? 0, 0, ',', '.') }}</strong>
                            <div class="text-[15px] font-normal leading-[1.6666666667] text-theme-gray dark:text-subtitle-dark mb-0 flex items-center" id="labels1Month">{{ $formaPago[0] ?? 'N/A' }}</div>
                        </div>
                        <div class="text-center py-[5px] px-[15px]">
                            <strong class="font-semibold text-[18px] text-dark dark:text-title-dark" id="series2Month">${{ number_format($montosPago[0] ?? 0, 0, ',', '.') }}</strong>
                            <div class="text-[15px] font-normal leading-[1.6666666667] text-theme-gray dark:text-subtitle-dark mb-0 flex items-center" id="labels2Month">{{ $formaPago[1] ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-span-12 2xl:col-span-12">
            <div class="bg-white dark:bg-box-dark m-0 p-0 text-body dark:text-subtitle-dark text-[15px] rounded-10 relative">
                <div class="px-[25px] text-dark dark:text-title-dark font-medium text-[17px] flex flex-wrap items-center justify-between max-sm:flex-col max-sm:h-auto max-sm:mb-[15px]">
                    <h2 class="mb-0 inline-flex items-center py-[16px] max-sm:pb-[5px] overflow-hidden whitespace-nowrap text-ellipsis text-[18px] font-semibold text-dark dark:text-title-dark capitalize">
                        INGRESOS VS GASTOS
                    </h2>
                </div>
                <div class="p-[25px] pt-0">
                    <div id="comisionGastosChart" role="tabpanel" class="opacity-100 transition-opacity duration-150 ease-linear data-[te-tab-active]:block">
                        <div dir="ltr" class="salesGrowthMonth"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    


@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // GRAFICO DE SERVICIOS POR INGRESOS POR MES
        var options = {
            chart: {
                type: 'bar',
                height: 350
            },
            series: [{
                name: 'INGRESOS',
                data: @json($datosMeses ?? [])
            }],
            xaxis: {
                categories: @json($labelsMeses ?? [])
            },
            colors: ['#6d28d9'],
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '50%',
                    endingShape: 'rounded'
                }
            },
            dataLabels: {
                enabled: false
            },
            tooltip: {
                y: {
                    formatter: function(val) {
                    // Formatea como $226.000
                    return "$" + val.toLocaleString('es-CO');
                    }
                }
            },
            yaxis: {
                labels: {
                    formatter: function (val) {
                        return "$" + val.toLocaleString('es-CO');
                    }
                }
            }
        };

        var chart = new ApexCharts(document.querySelector("#month"), options);
        chart.render();

        // GRAFICO DE FORMAS DE PAGO
        var options = {
            chart: {
                type: 'donut',
                height: 290
            },
            labels: @json($formaPago ?? ['N/A','N/A']),
            series: @json($montosPago ?? [0,0]),
            colors: ['#6d28d9','#06b6d4','#f59e42'], // añade colores si tienes más métodos
            legend: {
                position: 'bottom',
                fontSize: '16px',
                fontWeight: 600,
                markers: { width: 16, height: 16, radius: 12 }
            },
            dataLabels: {
                formatter: function (val, opts) {
                    // Muestra el valor total con formato moneda
                    return "$" + opts.w.globals.series[opts.seriesIndex].toLocaleString('es-CO');
                },
                style: { fontSize: '15px', fontWeight: 700 }
            },
            tooltip: {
                y: {
                    formatter: function(val) {
                        return "$" + val.toLocaleString('es-CO');
                    }
                }
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: '65%',
                        labels: {
                            show: true,
                            name: {
                                show: true,
                                fontSize: '18px',
                                fontWeight: 700,
                            },
                            value: {
                                show: true,
                                fontSize: '18px',
                                fontWeight: 700,
                                formatter: function (val) {
                                    return "$" + parseInt(val).toLocaleString('es-CO');
                                }
                            },
                            total: {
                                show: true,
                                showAlways: false,
                                fontSize: '18px',
                                fontWeight: 700,
                                label: 'Total',
                                formatter: function (w) {
                                    let sum = w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                    return "$" + sum.toLocaleString('es-CO');
                                }
                            }
                        }
                    }
                }
            }
        };
        var chart = new ApexCharts(document.querySelector("#formasPagoChart"), options);
        chart.render();

        // GRAFICO DE INGRESOS VS GASTOS
        var options = {
            chart: { type: 'bar', height: 350 },
            series: [
                { name: 'Comisión', data: @json($comisiones_por_mes ?? []) },
                { name: 'Gastos Fijos', data: @json($gastos_por_mes ?? []) }
            ],
            xaxis: { categories: @json($labelsMeses ?? []) },
            colors: ['#06b6d4', '#e3342f'], // azul y rojo
            legend: { position: 'top', fontSize: '16px', fontWeight: 700 },
            dataLabels: {
                enabled: true,
                formatter: function (val, opts) {
                    return val.toLocaleString('es-CO'); // Esto pone puntos miles como "2.070.000"
                },
                style: {
                    fontSize: '14px',
                    fontWeight: 'bold',
                    colors: ['#222'] // pone texto blanco sobre la barra
                }
            },
            plotOptions: {
                bar: {
                    dataLabels: {
                        position: 'top', // Posiciona el número arriba de la barra
                    },
                },
            },
            tooltip: {
                y: { formatter: function(val) { return "$" + val.toLocaleString('es-CO'); } }
            },
            yaxis: {
                labels: { formatter: function(val) { return "$" + val.toLocaleString('es-CO'); } }
            }
        };
        var chart = new ApexCharts(document.querySelector("#comisionGastosChart"), options);
        chart.render();
    });
</script>

@endpush  
</x-admin-layout>