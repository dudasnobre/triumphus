<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Championship, GalleryItem};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index(Championship $championship)
    {
        return view('admin.gallery.index', ['c' => $championship, 'items' => $championship->gallery()->latest()->get()]);
    }

    public function store(Request $r, Championship $championship)
    {
        $d = $r->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'caption' => ['nullable', 'string', 'max:140'],
        ]);
        $championship->gallery()->create([
            'path' => $r->file('photo')->store('gallery', 'public'),
            'caption' => $d['caption'] ?? null,
            'user_id' => $r->user()->id,
        ]);
        return back()->with('success', 'Foto adicionada.');
    }

    public function destroy(GalleryItem $gallery)
    {
        Storage::disk('public')->delete($gallery->path);
        $gallery->delete();
        return back()->with('success', 'Foto removida.');
    }
}
