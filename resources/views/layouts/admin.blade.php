@props(['breadcrumb' => []])

<!DOCTYPE html>
<html dir="ltr" class="scroll-smooth focus:scroll-auto" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SERVIGO') }}</title>

        <!-- inject:css-->
        <link rel="stylesheet" href="{{ asset('backend/assets/vendor_assets/css/apexcharts.min.css') }}">
        <link rel="stylesheet" href="{{ asset('backend/assets/vendor_assets/css/datepicker.min.css') }}">
        <link rel="stylesheet" href="{{ asset('backend/assets/vendor_assets/css/line-awesome.min.css') }}">
        <link rel="stylesheet" href="{{ asset('backend/assets/vendor_assets/css/nouislider.min.css') }}">
        <link rel="stylesheet" href="{{ asset('backend/assets/vendor_assets/css/quill.snow.css') }}">
        <link rel="stylesheet" href="{{ asset('backend/assets/vendor_assets/css/svgMap.min.css') }}">
        <link rel="stylesheet" href="{{ asset('tailwind2.css') }}">
        <!-- endinject -->

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap" rel="stylesheet">
        
        <!-- Icons -->
        <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">

        <!-- Favicon local -->
        <link rel="icon" href="{{ asset('logoicon.png') }}" type="image/png">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles
    </head>
    
    <body class=" bg-white [&.dark]:bg-main-dark font-jost relative text-[15px] font-normal leading-[1.5] m-0 p-0">
        
        <!-- Aside -->
        @include('layouts.partials.admin.sidebar')

        <!-- Wrapping Content -->
        <div class="relative flex flex-col flex-1 !transition-all !duration-[0.2s] ease-linear delay-[0s] bg-normalBG dark:bg-main-dark" id="content">

            <!-- Header -->
            @include('layouts.partials.admin.navigation')

            <!-- Main Content -->
            <main class="bg-normalBG dark:bg-main-dark">
                <div class=" mx-[30px] min-h-[calc(100vh-195px)] mb-[30px] ssm:mt-[30px] mt-[15px]">

                    <div class="grid grid-cols-12 gap-5">
                        @include('layouts.partials.admin.breadcrumb')
                    </div>
                    {{ $slot }}
                </div>
            </main>
        </div>
   
        <!-- Preloader -->

        <div class="preloader fixed w-full h-full z-[9999] flex items-center justify-center top-0 bg-white dark:bg-black">
            <div class="animate-spin inline-block w-[50px] h-[50px] border-[3px] border-current border-t-transparent text-primary rounded-full" role="status" aria-label="loading">
                <span class="sr-only">Loading...</span>
            </div>
        </div>

        <!-- End: Preloader -->

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <!-- inject:js-->
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>        
        <script src="{{ asset('backend/assets/vendor_assets/js/datepicker-full.min.js') }}"></script>
        <script src="{{ asset('backend/assets/vendor_assets/js/fslightbox.js') }}"></script>
        <script src="{{ asset('backend/assets/vendor_assets/js/index.global.min.js') }}"></script>
        <script src="{{ asset('backend/assets/vendor_assets/js/mixitup.min.js') }}"></script>
        <script src="{{ asset('backend/assets/vendor_assets/js/moment.min.js') }}"></script>
        <script src="{{ asset('backend/assets/vendor_assets/js/nouislider.min.js') }}"></script>
        <script src="{{ asset('backend/assets/vendor_assets/js/quill.js') }}"></script>
        <script src="{{ asset('backend/assets/vendor_assets/js/svg-pan-zoom.min.js') }}"></script>
        <script src="{{ asset('backend/assets/vendor_assets/js/svgMap.min.js') }}"></script>
        <script src="{{ asset('backend/assets/vendor_assets/js/tw-elements.umd.min.js') }}"></script>
        <script src="{{ asset('backend/assets/vendor_assets/js/yscountdown.min.js') }}"></script>
        <script src="{{ asset('backend/assets/theme_assets/js/main.js') }}"></script>
        <!-- endinject-->

        @livewireScripts

        @stack('js')

        @if (session('swal'))
            <script>
                Swal.fire({!! json_encode(session('swal')) !!});
            </script>
        @endif
    </body>
</html>
