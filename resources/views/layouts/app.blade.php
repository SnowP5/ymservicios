<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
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
    <body class="bg-normalBG dark:bg-main-dark font-jost relative text-[15px] font-normal leading-[1.5] m-0 p-0">

        <!-- Main Content -->
        <main class="">
            <div class="mx-[30px] min-h-[calc(100vh-195px)] mb-[30px] ssm:mt-[30px] mt-[15px]">
                @livewire('FormYM')
            </div>
        </main>
        <!-- End: Main Content -->

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <!-- inject:js-->
        <script src="{{ asset('backend/assets/vendor_assets/js/apexcharts.min.js') }}"></script>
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
