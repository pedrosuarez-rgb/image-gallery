<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Album;
use App\Models\Photo;
use App\Http\Requests\PhotoRequest;

class PhotoController extends Controller
{
    // Show photos from an album
    public function index($albumId)
    {
        $album = Album::findOrFail($albumId);
        
        // Check if album belongs to user
        if($album->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para ver este álbum.');
        }
        
        $photos = $album->photos()->orderBy('created_at', 'desc')->get();
        return view('album.photos', compact('album', 'photos'));
    }

    // Show form to upload photo
    public function create($albumId)
    {
        $album = Album::findOrFail($albumId);
        
        // Check if album belongs to user
        if($album->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para subir fotos a este álbum.');
        }
        
        return view('album.create-photo', compact('album'));
    }

    // Store new photo
    public function store(PhotoRequest $request, $albumId)
    {
        $album = Album::findOrFail($albumId);
        
        // Check if album belongs to user
        if($album->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para subir fotos a este álbum.');
        }
        
        // Upload image
        if($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs('photos', $imageName, 'public');
            
            // Create photo record
            $photo = new Photo();
            $photo->title = $request->title;
            $photo->path = Storage::url($path);
            $photo->album_id = $album->id;
            $photo->save();
            
            return redirect()->route('photos.index', $album->id)
                ->with('success', '¡Foto subida exitosamente!');
        }
        
        return redirect()->back()->with('error', 'Error al subir la foto.');
    }

    // Show form to edit photo
    public function edit($albumId, $photoId)
    {
        $album = Album::findOrFail($albumId);
        $photo = Photo::findOrFail($photoId);
        
        // Check if album belongs to user
        if($album->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para editar esta foto.');
        }
        
        return view('album.edit-photo', compact('album', 'photo'));
    }

    // Update photo
    public function update(Request $request, $albumId, $photoId)
    {
        $album = Album::findOrFail($albumId);
        $photo = Photo::findOrFail($photoId);
        
        // Check if album belongs to user
        if($album->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para editar esta foto.');
        }
        
        $request->validate([
            'title' => 'required|min:3|max:255'
        ]);
        
        $photo->title = $request->title;
        $photo->save();
        
        return redirect()->route('photos.index', $album->id)
            ->with('success', '¡Foto actualizada exitosamente!');
    }

    // Delete photo
    public function destroy($albumId, $photoId)
    {
        $album = Album::findOrFail($albumId);
        $photo = Photo::findOrFail($photoId);
        
        // Check if album belongs to user
        if($album->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para eliminar esta foto.');
        }
        
        // Delete image file from storage
        $path = str_replace('/storage/', '', $photo->path);
        Storage::disk('public')->delete($path);
        
        // Delete photo record
        $photo->delete();
        
        return redirect()->route('photos.index', $album->id)
            ->with('success', '¡Foto eliminada exitosamente!');
    }
}