<div class="col-span-12">
    <!-- Breadcrumb Section Adaptado -->
    <div class="leading-[1.8571428571] flex flex-wrap sm:justify-between justify-center items-center ssm:mb-[33px] mb-[18px] max-sm:flex-col gap-x-[15px] gap-y-[5px]">
        <!-- Title -->
        <h4 class="capitalize text-[20px] text-dark dark:text-title-dark font-semibold">
            {{ $breadcrumb[count($breadcrumb)-1]['name'] ?? '' }}
        </h4>
        <!-- Breadcrumb Navigation -->
        <div class="flex flex-wrap justify-center">
            <nav>
                <ol class="flex flex-wrap p-0 mb-0 list-none gap-[8px] max-sm:justify-center">
                    @foreach($breadcrumb as $i => $item)
                        <li class="inline-flex items-center">
                            @isset($item['route'])
                                <a class="text-[14px] font-normal leading-[20px] text-body dark:text-neutral-200 hover:text-primary group"
                                   href="{{ $item['route'] }}">
                                    @if ($i === 0)
                                        <i class="uil uil-estate text-light dark:text-white/50 me-[8px] text-[16px] group-hover:text-current"></i>
                                    @endif
                                    {{ $item['name'] }}
                                </a>
                            @else
                                <span class="text-[14px] font-normal leading-[20px] flex items-center capitalize text-light dark:text-subtitle-dark">{{ $item['name'] }}</span>
                            @endisset
                        </li>
                        @if ($i != count($breadcrumb)-1)
                            <!-- Separador -->
                            <li class="inline-flex items-center before:content-[''] before:w-1 before:h-1 before:bg-light-extra before:me-[7px] before:rounded-[50%]"></li>
                        @endif
                    @endforeach
                </ol>
            </nav>
        </div>
    </div>
</div>
