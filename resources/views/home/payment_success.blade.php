<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-100 dark:bg-gray-900">
<head>
    <meta charset="UTF-8">
    <title>Thank You</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css']) <!-- or your CSS setup -->
</head>
<body class="h-full flex items-center justify-center px-4">

    <div class="max-w-md w-full text-center space-y-6 bg-white dark:bg-gray-800 p-8 rounded-xl shadow-md">
        <div class="flex justify-center">
            <!-- Success Checkmark SVG -->
            <svg class="w-16 h-16 text-green-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-opacity="0.2" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
            </svg>
        </div>

        <h1 class="text-2xl font-semibold text-gray-800 dark:text-white">Payment Successful</h1>

        <p class="text-gray-600 dark:text-gray-300">
            Thank you for your purchase. A confirmation email has been sent to you.
        </p>

        <a href="/" class="inline-block mt-4 px-5 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition">
            Continue Shopping
        </a>
    </div>

</body>
</html>
