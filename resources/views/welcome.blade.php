<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased font-sans">
        <?php 
            $nama = 'Pengunjung';
            $name = 'Guest';
            $email = 'pengunjung@guest.com';
         ?>
       <div class=" bg-gray-800">
            @include('livewire.welcome.navigation')
            {{-- If you look to others for fulfillment, you will never truly be fulfilled. --}}
            @include('layouts.Users.hero')
            @include('layouts.Users.liniFeature')
            @include('layouts.Users.about')
            @include('livewire.layout.footer')
        </div>
    </body>
</html>
