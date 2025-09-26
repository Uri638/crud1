<!DOCTYPE html>
   <html lang="es">
   <head>
       <meta charset="UTF-8">
       <meta name="viewport" content="width=device-width, initial-scale=1.0">
       <title>Canciones</title>
       <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
   </head>
   <body>
       <div class="container">
           <h1>Canciones</h1>
           <a href="{{ route('songs.create') }}" class="btn create-song">Nueva Canción</a>
           @if (session('success'))
               <div class="success-message">{{ session('success') }}</div>
           @endif
           <table class="song-table">
               <thead>
                   <tr>
                       <th>Título</th>
                       <th>Artista</th>
                       <th>Género</th>
                       <th>Acciones</th>
                   </tr>
               </thead>
               <tbody>
                   @foreach ($songs as $song)
                       <tr>
                           <td>{{ $song->title }}</td>
                           <td>{{ $song->artist }}</td>
                           <td>{{ $song->genre ?? 'N/A' }}</td>
                           <td>
                               <a href="{{ route('songs.edit', $song) }}" class="edit-song">Editar</a>
                               <form action="{{ route('songs.destroy', $song) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Seguro que quieres eliminar?')">
                                   @csrf
                                   @method('DELETE')
                                   <button type="submit" class="delete-song">Eliminar</button>
                               </form>
                           </td>
                       </tr>
                   @endforeach
               </tbody>
           </table>
       </div>
   </body>
   </html>