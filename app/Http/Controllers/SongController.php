<?php

   namespace App\Http\Controllers;

   use App\Models\Song;
   use Illuminate\Http\Request;

   class SongController extends Controller
   {
       public function index()
       {
           $songs = Song::all();
           return view('songs.index', compact('songs'));
       }

       public function create()
       {
           return view('songs.create');
       }

       public function store(Request $request)
       {
           $request->validate([
               'title' => 'required|string|max:255',
               'artist' => 'required|string|max:255',
               'genre' => 'nullable|string|max:255',
           ]);

           Song::create($request->all());

           return redirect()->route('songs.index')->with('success', 'Canción agregada.');
       }

       public function edit(Song $song)
       {
           return view('songs.edit', compact('song'));
       }

       public function update(Request $request, Song $song)
       {
           $request->validate([
               'title' => 'required|string|max:255',
               'artist' => 'required|string|max:255',
               'genre' => 'nullable|string|max:255',
           ]);

           $song->update($request->all());

           return redirect()->route('songs.index')->with('success', 'Canción actualizada.');
       }

       public function destroy(Song $song)
       {
           $song->delete();
           return redirect()->route('songs.index')->with('success', 'Canción eliminada.');
       }
   }