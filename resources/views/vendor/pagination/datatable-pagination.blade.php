@if ($paginator->hasPages())
<div class="flex items-center pt-[30px] justify-center border-t border-regular dark:border-box-dark-up">
    <nav aria-label="Page navigation example">
        <ul class="flex items-center justify-center gap-2 list-style-none listItemActive">
            {{-- Previous Page Link --}}
            <li>
                @if ($paginator->onFirstPage())
                    <i class="uil uil-angle-left text-[16px]"></i>
                @else
                    <a wire:click.prevent="previousPage" wire:loading.attr="disabled"
                        class="relative flex justify-center items-center rounded bg-transparent h-[30px] w-[30px]  text-light transition-all duration-300 dark:text-white dark:hover:bg-box-dark-up dark:hover:text-white  border border-regular dark:border-box-dark-up  text-[13px] font-normal capitalize text-[rgb(64_64_64_/_var(--tw-text-opacity))] duration ease-in-out border-solid hover:bg-primary hover:text-white cursor-pointer"
                        href="#" aria-label="Previous">
                        <i class="uil uil-angle-left text-[16px]"></i>
                    </a>
                @endif
            </li>
            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li>
                        <a class="relative flex justify-center items-center border border-regular dark:border-box-dark-up rounded bg-white text-dark h-[30px] w-[30px] text-sm transition-all duration-300 hover:bg-primary hover:text-white dark:text-white dark:bg-box-dark-up dark:hover:text-white [&.active]:bg-primary [&.active]:text-white">{{ $element }}</a>
                    </li>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li aria-current="{{ $page == $paginator->currentPage() ? 'page' : '' }}">
                            @if ($page == $paginator->currentPage())
                                <span class="relative flex justify-center items-center border border-regular dark:border-box-dark-up rounded bg-white text-dark h-[30px] w-[30px] text-sm transition-all duration-300 hover:bg-primary hover:text-white dark:text-white dark:bg-box-dark-up dark:hover:text-white [&.active]:bg-primary [&.active]:text-white active">{{ $page }}</span>
                            @else
                                <a wire:click.prevent="gotoPage({{ $page }})" wire:loading.attr="disabled"
                                    class="relative flex justify-center items-center border border-regular dark:border-box-dark-up rounded bg-white text-dark h-[30px] w-[30px] text-sm transition-all duration-300 hover:bg-primary hover:text-white dark:text-white dark:bg-box-dark-up dark:hover:text-white [&.active]:bg-primary [&.active]:text-white" href="#">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach
            {{-- Next Page Link --}}
            <li>
                @if ($paginator->hasMorePages())
                    <a wire:click.prevent="nextPage" wire:loading.attr="disabled"
                        class="relative flex justify-center items-center rounded bg-transparent h-[30px] w-[30px]  text-light transition-all duration-300 dark:text-white dark:hover:bg-box-dark-up dark:hover:text-white  border border-regular dark:border-box-dark-up text-[13px] font-normal capitalize text-[rgb(64_64_64_/_var(--tw-text-opacity))] duration ease-in-out border-solid hover:bg-primary hover:text-white cursor-pointer"
                        href="#" aria-label="Next">
                        <i class="uil uil-angle-right text-[16px]"></i>
                    </a>
                @else
                    <span class="relative flex justify-center items-center rounded bg-transparent h-[30px] w-[30px]  text-light transition-all duration-300 dark:text-white dark:hover:bg-box-dark-up dark:hover:text-white  border border-regular dark:border-box-dark-up text-[13px] font-normal capitalize text-[rgb(64_64_64_/_var(--tw-text-opacity))] duration ease-in-out border-solid hover:bg-primary hover:text-white cursor-not-allowed opacity-60">
                        <i class="uil uil-angle-right text-[16px]"></i>
                    </span>
                @endif
            </li>
        </ul>
    </nav>
</div>
@endif
