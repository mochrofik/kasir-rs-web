<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Sistem RS' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style type="text/tailwindcss">
        @theme {
            --color-success-50: #ecfdf5;
            --color-success-100: #d1fae5;
            --color-success-200: #a7f3d0;
            --color-success-700: #047857;
            --color-success-800: #065f46;

            --color-danger-50: #fef2f2;
            --color-danger-100: #fee2e2;
            --color-danger-200: #fecaca;
            --color-danger-700: #b91c1c;
            --color-danger-800: #991b1b;

            --color-warning-50: #fffbeb;
            --color-warning-100: #fef3c7;
            --color-warning-200: #fde68a;
            --color-warning-700: #b45309;
            --color-warning-800: #92400e;
        }
    </style>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-slate-100 font-sans text-slate-800">

    <div class="flex min-h-screen">
        <x-sidebar />
        <main class="flex-1 flex flex-col overflow-hidden">
            <x-navbar />
            <div class="p-8 overflow-y-auto">
                {{ $slot }}
            </div>
        </main>
    </div>
</body>

</html>
