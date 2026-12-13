<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="Сервис сбора отзывов с Яндекс Карт: подключите карточку организации, загрузите отзывы и смотрите рейтинг в одном кабинете.">

        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="sitemap" type="application/xml" title="Sitemap" href="{{ url('/sitemap.xml') }}">
        @include('partials.favicon')

        @vite(['resources/css/app.css', 'resources/js/app.ts'])
    </head>
    <body class="antialiased">
        <div id="app">
            <h1>Yandex Parser — сбор отзывов с Яндекс Карт</h1>
        </div>
    </body>
</html>
