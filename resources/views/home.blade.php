<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Clínica Bella Derm</title>

        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=chat,verified,tune,lock,schedule,face_3,auto_fix_high,spa,water_drop,sunny,accessibility_new,visibility,clinical_notes,menu,close,format_list_bulleted,medical_services,meeting_room,bolt,verified_user,location_on,map,near_me,phone_in_talk" />

        <style>
            .material-symbols-outlined {
                font-variation-settings:
                'FILL' 0,
                'wght' 400,
                'GRAD' 0,
                'opsz' 24
            }
        </style>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        @include('containers.header')

        <main class="">
            @include('containers.banner')
            @include('containers.about')
            @include('containers.treatments')
            @include('containers.benefits')
            @include('containers.results')
            @include('containers.testimonials')
            @include('containers.faq')
            @include('containers.location')
            @include('containers.cta')
        </main>

        @include('containers.footer')
    </body>
</html>
