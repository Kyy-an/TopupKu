@php
    use App\Models\WebsiteSetting;

    $siteTitle = WebsiteSetting::getValue('site_title');
@endphp

<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $siteTitle ?: 'Tempat topup terpercaya nomor #1' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @include('components.seo-meta')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>
  <body class="bg-linear-to-r from-sky-950 to-blue-950">
    <header class="fixed top-0 left-0 w-full z-50 bg-black/80 shadow-sm">
      <div class="flex items-center px-3 md:px-6 h-16">
        <x-logo />
          <div class="px-0 ml-auto flex items-center gap-1">
            <x-search />
            <x-language />
            <x-sidebar />
          </div>
      </div>
    </header>
    <main class="mt-21 mb-10 mx-4">
        @yield('content')
    </main>
  </body>
</html>