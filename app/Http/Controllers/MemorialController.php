<?php

namespace App\Http\Controllers;

use App\Models\Memorial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemorialController extends Controller
{
    private function resolveMemorial(?string $slug = null): Memorial
    {
        if ($slug) {
            return Memorial::where('slug', $slug)->firstOrFail();
        }

        return Memorial::where('is_default', true)->first()
            ?? Memorial::firstOrFail();
    }

    public function portal(): View
    {
        $memorial = $this->resolveMemorial();
        $memorial->load(['visiblePhotos', 'visibleCondolences']);
        $mobileUrl = route('memorial.movil', ['slug' => $memorial->slug]);

        return view('portal', compact('memorial', 'mobileUrl'));
    }

    public function pantalla(?string $slug = null): View
    {
        $memorial = $this->resolveMemorial($slug);
        $memorial->load(['visiblePhotos', 'visibleCondolences']);
        $mobileUrl = route('memorial.movil', ['slug' => $memorial->slug]);

        return view('pantalla', compact('memorial', 'mobileUrl'));
    }

    public function movil(?string $slug = null): View
    {
        $memorial = $this->resolveMemorial($slug);
        $memorial->load(['visiblePhotos', 'visibleCondolences']);
        $participants = $memorial->participantsCount();
        $mobileUrl = route('memorial.movil', ['slug' => $memorial->slug]);

        return view('movil', compact('memorial', 'participants', 'mobileUrl'));
    }

    public function state(Memorial $memorial): JsonResponse
    {
        $memorial->load(['visiblePhotos', 'visibleCondolences']);

        return response()->json([
            'id' => $memorial->id,
            'slug' => $memorial->slug,
            'full_name' => $memorial->full_name,
            'photos' => $memorial->visiblePhotos->map(fn ($p) => [
                'id' => $p->id,
                'url' => $p->url,
                'author_name' => $p->author_name,
                'relationship' => $p->relationship,
                'caption' => $p->caption,
            ])->values(),
            'condolences' => $memorial->visibleCondolences->map(fn ($c) => [
                'id' => $c->id,
                'author_name' => $c->author_name,
                'relationship' => $c->relationship,
                'message' => $c->message,
            ])->values(),
        ]);
    }

    public function registerVisit(Memorial $memorial): JsonResponse
    {
        $memorial->increment('visits');

        return response()->json([
            'visits' => $memorial->visits,
            'participants' => $memorial->participantsCount(),
        ]);
    }

    public function storePhoto(Request $request, Memorial $memorial): RedirectResponse
    {
        $validated = $request->validate([
            'author_name' => ['required', 'string', 'max:120'],
            'relationship' => ['nullable', 'string', 'max:80'],
            'caption' => ['nullable', 'string', 'max:255'],
            'photos' => ['required', 'array', 'min:1', 'max:10'],
            'photos.*' => ['image', 'max:15360'],
        ]);

        foreach ($request->file('photos') as $file) {
            $path = $file->store('memorials', 'public');
            $memorial->photos()->create([
                'url' => '/storage/' . $path,
                'author_name' => $validated['author_name'],
                'relationship' => $validated['relationship'] ?? null,
                'caption' => $validated['caption'] ?? null,
                'is_visible' => true,
            ]);
        }

        return redirect()
            ->route('memorial.movil', ['slug' => $memorial->slug])
            ->with('toast', '¡Fotografía enviada a la pantalla de recepción!');
    }

    public function storeCondolence(Request $request, Memorial $memorial): RedirectResponse
    {
        $validated = $request->validate([
            'author_name' => ['required', 'string', 'max:120'],
            'relationship' => ['nullable', 'string', 'max:80'],
            'message' => ['required', 'string', 'max:1500'],
        ]);

        $memorial->condolences()->create([
            'author_name' => $validated['author_name'],
            'relationship' => $validated['relationship'] ?? null,
            'message' => $validated['message'],
            'is_visible' => true,
        ]);

        return redirect()
            ->route('memorial.movil', ['slug' => $memorial->slug])
            ->with('toast', '¡Condolencia enviada a la pantalla de recepción!');
    }
}
