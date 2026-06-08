<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Album;
use App\Http\Requests\AlbumRequest;

class AlbumController extends Controller
{
    // Show all albums
    public function index()
    {
        $albums = Auth::user()->albums()->orderBy('created_at', 'desc')->get();
        return view('album.index', compact('albums'));
    }

    // Show form to create album
    public function create()
    {
        return view('album.create');
    }

    // Store new album
    public function store(AlbumRequest $request)
    {
        $album = new Album();
        $album->name = $request->name;
        $album->description = $request->description;
        $album->user_id = Auth::id();
        $album->save();

        return redirect()->route('albums.index')
            ->with('success', '¡Álbum creado exitosamente!');
    }

    // Show form to edit album
    public function edit($id)
    {
        $album = Album::findOrFail($id);
        
        // Check if album belongs to user
        if($album->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para editar este álbum.');
        }
        
        return view('album.edit', compact('album'));
    }

    // Update album
    public function update(AlbumRequest $request, $id)
    {
        $album = Album::findOrFail($id);
        
        // Check if album belongs to user
        if($album->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para editar este álbum.');
        }
        
        $album->name = $request->name;
        $album->description = $request->description;
        $album->save();

        return redirect()->route('albums.index')
            ->with('success', '¡Álbum actualizado exitosamente!');
    }

    // Delete album
    public function destroy($id)
    {
        $album = Album::findOrFail($id);
        
        // Check if album belongs to user
        if($album->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para eliminar este álbum.');
        }
        
        // Delete album (photos will be deleted automatically due to cascade)
        $album->delete();

        return redirect()->route('albums.index')
            ->with('success', '¡Álbum eliminado exitosamente!');
    }
}