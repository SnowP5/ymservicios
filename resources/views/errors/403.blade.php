<x-admin-layout>
<div class="grid grid-cols-12 gap-5">
   <div class="col-span-12">

      <!-- Error 404 Page -->
      <div class="flex justify-center items-center flex-col min-h-screen pb-36 px-[15px] text-center mb-[30px]">
         <!-- 404 Image -->
         <figure>
            <img class="mx-auto mb-20 text-white" src="{{ asset('backend/images/svg/404.svg') }}" alt="403">
            <figcaption>
               <!-- Error Title -->
               <h1 class="mb-5 text-6xl font-semibold text-light-extra dark:text-title-dark max-ssm:text-5xl max-xs:text-4xl">403</h1>
               <!-- Error Message -->
               <p class="mb-6 text-lg font-medium text-body dark:text-subtitle-dark max-xs:text-base">¡Lo sentimos! No tiene permiso para acceder a esta página.</p>
               <!-- Return Home Button -->
               <a href="{{ route('admin.dashboard') }}" class="active">
                  <button type="button" class="bg-primary border-primary hover:bg-primary-hbr rounded-6 px-[20px] capitalize text-[15px] h-11 inline-flex items-center justify-center text-white transition duration-300">
                     <span>Regresar al tablero</span>
                  </button>
               </a>
            </figcaption>
         </figure>
      </div>

   </div>
</div>
</x-admin-layout>