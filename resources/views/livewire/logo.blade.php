<div class="bg-white dark:bg-box-dark rounded-[10px]">
    <label class="block mb-2 text-sm font-medium capitalize text-dark dark:text-title-dark">Logo:</label>
    <div class="sm:px-[40px] px-[30px] pt-[26px] pb-[40px]">
        <label for="logo-upload" class="flex flex-col items-center justify-center w-full sm:min-h-[280px] bg-white dark:bg-box-dark mb-[30px] mx-auto p-2.5 rounded-[10px] border-2 border-dashed border-[#c6d0dc] dark:border-box-dark-up hover:border-primary dark:hover:border-primary cursor-pointer transition-all duration-300 ease-linear">
            <div class="flex flex-col items-center justify-center pt-5 pb-6 text-center">
                <div class="text-[25px] text-light dark:text-subtitle-dark mb-[5px]">
                    <i class="uil uil-export"></i>
                </div>
                <span class="text-[15px] font-normal text-light-extra dark:text-subtitle-dark capitalize leading-[24px]">Arrastra y suelta la imagen</span>
                <p class="text-[16px] font-medium text-dark dark:text-title-dark mt-[5px]">o<a class="text-primary" href="#"> Seleccionar </a>desde tu ordenador</p>
            </div>
            <input id="logo-upload" type="file" wire:model="tempLogo" name="logo" class="hidden" accept="image/*">
        </label>

        @error('tempLogo') 
            <span class="text-danger text-sm">{{ $message }}</span>
        @enderror

        @if($tempLogo || $empresa->logo)
        <div class="flex items-center gap-x-[20px] gap-y-[10px]">
            <figure class="min-w-[80px] w-[80px] h-[80px] flex items-center justify-center bg-regular dark:bg-box-dark-up rounded-4 p-[5px]">
                <img class="object-cover w-full h-full" 
                     src="{{ $tempLogo ? $tempLogo->temporaryUrl() : Storage::url($empresa->logo) }}"
                     alt="Logo de la empresa">
            </figure>
            <figcaption class="flex items-center justify-between w-full gap-x-[15px] gap-y-[5px]">
                <h6 class="capitalize leading-[21px] text-dark dark:text-title-dark text-[15px] font-medium">
                    Logo de la empresa
                </h6>
                <button type="button" 
                        wire:click="deleteLogo"
                        class="w-[38px] h-[38px] flex items-center text-light-extra hover:bg-danger/10 justify-center text-[18px] cursor-pointer remove-event-wrapper uil uil-trash-alt hover:text-danger rounded-full">
                </button>
            </figcaption>
        </div>
        @endif
    </div>
</div>