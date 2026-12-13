<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Страница не найдена. Вернитесь на главную Yandex Parser — сервиса сбора отзывов с Яндекс Карт.">

        <title>Страница не найдена — {{ config('app.name', 'Laravel') }}</title>
        @include('partials.favicon')

        @vite(['resources/css/app.css'])
    </head>
    <body class="antialiased">
        <main class="mx-auto flex min-h-screen max-w-md items-center p-8">
            <div class="w-full space-y-4">
                <p class="text-sm text-neutral-500">Ошибка 404</p>
                <h1 class="text-2xl font-semibold">Страница не найдена</h1>
                <p class="text-neutral-600">
                    Запрошенный адрес не существует. Проверьте ссылку или откройте главную страницу сервиса.
                </p>
                <a
                    href="{{ url('/') }}"
                    class="inline-block rounded bg-neutral-900 px-4 py-2 text-white"
                >
                    На главную
                </a>
            </div>
        </main>
    </body>
</html>
