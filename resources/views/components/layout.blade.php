<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>User Story 1</title>
</head>
<body>
    <x-navbar />

    <div class="flex-grow-1 d-flex flex-column">
        {{ $slot }}
    </div>

    <x-footer />

</body>
</html>