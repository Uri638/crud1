<!DOCTYPE html>
   <html lang="es">
   <head>
       <meta charset="UTF-8">
       <meta name="viewport" content="width=device-width, initial-scale=1.0">
       <title>Agregar Canción</title>
       <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
   </head>
   <body>
       <div class="container">
           <h1>Agregar Canción</h1>
           <form method="POST" action="{{ route('songs.store') }}">
               @csrf
               <div class="form-group">
                   <label for="title">Título</label>
                   <input type="text" name="title" id="title" class="form-input" required>
               </div>
               <div class="form-group">
                   <label for="artist">Artista</label>
                   <input type="text" name="artist" id="artist" class="form-input" required>
               </div>
               <div class="form-group">
                   <label for="genre">Género</label>
                   <input type="text" name="genre" id="genre" class="form-input">
               </div>
               <a href="{{ route('songs.index') }}" class="btn back-button">Regresar</a>
               <button type="submit" class="btn submit-button">Guardar</button>
           </form>
       </div>
   </body>
   </html>