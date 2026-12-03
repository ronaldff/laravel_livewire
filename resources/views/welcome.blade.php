<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @fonts

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body>
    {{-- <livewire:user-search />  --}}
    <livewire:profile-form />
    <livewire:profile-directory />
    {{-- <livewire:product-card name="Wireless Mouse" price="2000" description="wireless mouse in affordable price" /> --}}
</body>

</html>
