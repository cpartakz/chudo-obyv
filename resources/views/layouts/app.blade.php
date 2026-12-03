<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Чудо Обувь</title>
    
    <!-- Иконка приложения -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">

    <style>
        /* Сброс отступов */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        /* Чтобы подвал был внизу */
        html, body {
            height: 100%;
        }

        body {
            display: flex;
            flex-direction: column;
            font-family: 'Calibri', sans-serif; /* Шрифт по брендбуку */
            background-color: #FFFFFF; /* Основной фон */
        }

        main {
            flex: 1; /* Растягивает контент, прижимая подвал вниз */
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }

        /* Стили для карточек */
        .card {
            border: 1px solid #ccc;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 5px;
            background: white;
        }

        .error {
            color: red;
        }
    </style>
</head>
<body>
    <x-header />
    
    <main>
        @if(session('success'))
            <p style="color: green; padding: 10px; background: #D2F6E7; border-radius: 5px;">
                {{ session('success') }}
            </p>
        @endif
        
        @yield('content')
    </main>

    <x-footer />
</body>
</html>