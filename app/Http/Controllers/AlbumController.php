<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Participant;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AlbumController extends BaseController
{
    use AuthorizesRequests;
    
    public function dashboard()
    {
        $albums = Auth::user()->albums()->with('participants')->get();
        return view('dashboard', compact('albums'));
    }

    public function create()
    {
        return view('albums.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 10),
            'description' => 'nullable|string|max:1000',
        ]);

        $album = Auth::user()->albums()->create([
            'name' => $request->name,
            'year' => $request->year,
            'description' => $request->description,
        ]);

        return redirect()->route('albums.edit', $album)->with('success', 'Álbum criado com sucesso!');
    }

    public function edit(Album $album)
    {
        $this->authorize('update', $album);
        return view('albums.edit', compact('album'));
    }

    public function update(Request $request, Album $album)
    {
        $this->authorize('update', $album);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 10),
            'description' => 'nullable|string|max:1000',
        ]);

        $album->update([
            'name' => $request->name,
            'year' => $request->year,
            'description' => $request->description,
        ]);

        return redirect()->route('albums.edit', $album)->with('success', 'Álbum atualizado com sucesso!');
    }

    public function addParticipant(Request $request, Album $album)
    {
        $this->authorize('update', $album);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('participants', 'public');
        }

        $album->participants()->create([
            'name' => $request->name,
            'photo_path' => $photoPath,
        ]);

        return redirect()->route('albums.edit', $album)->with('success', 'Participante adicionado com sucesso!');
    }

    public function removeParticipant(Album $album, Participant $participant)
    {
        $this->authorize('update', $album);
        
        if ($participant->album_id !== $album->id) {
            abort(403);
        }

        if ($participant->photo_path) {
            Storage::disk('public')->delete($participant->photo_path);
        }

        $participant->delete();

        return redirect()->route('albums.edit', $album)->with('success', 'Participante removido com sucesso!');
    }

    public function destroy(Album $album)
    {
        $this->authorize('delete', $album);
        
        // Remove all participant photos
        foreach ($album->participants as $participant) {
            if ($participant->photo_path) {
                Storage::disk('public')->delete($participant->photo_path);
            }
        }

        $album->delete();

        return redirect()->route('dashboard')->with('success', 'Álbum excluído com sucesso!');
    }
}
