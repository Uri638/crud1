<!DOCTYPE html>
   <html lang="es">
   <head>
       <meta charset="UTF-8">
       <meta name="viewport" content="width=device-width, initial-scale=1.0">
       <title>Bienvenido</title>
       <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
   </head>
   <body>
       <div class="container">
           <h1>¡Bienvenido a tu Lista de Canciones!</h1>
           <p>Administra tus canciones favoritas con facilidad.</p>
           <a href="{{ route('songs.index') }}" class="btn submit-button">Entrar al CRUD</a>
       </div>
   </body>
   </html>