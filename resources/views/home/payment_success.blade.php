<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Styles -->
    @livewireStyles
</head>

<body class="h-full flex items-center justify-center px-4">

    <div class="max-w-lg w-full text-center space-y-6 p-8">
        <h1 class="text-4xl font-semibold text-gray-800">Payment Successful</h1>

        <div class="flex justify-center">
            <!-- Success Checkmark SVG -->
            <x-success-svg />
        </div>


        <p class="text-gray-800">
            Thank you for your purchase. An invoice for your payment has been sent to you email.
        </p>

        <a href="/" class="inline-block mt-4 px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
            Continue Shopping
        </a>
    </div>

</body>

</html>
