<?php

namespace App\Http\Controllers;

use App\Models\Memorial;
use App\Models\MemorialCondolence;
use App\Models\MemorialPhoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminMemorialController extends Controller
{
    public function index(?string $slug = null): View
    {
        $memorials = Memorial::orderByDesc('is_default')->orderBy('full_name')->get();
        $memorial = $slug
            ? Memorial::where('slug', $slug)->firstOrFail()
            : ($memorials->firstWhere('is_default', true) ?? $memorials->firstOrFail());

        $memorial->load(['photos', 'condolences']);
        $mobileUrl = route('memorial.movil', ['slug' => $memorial->slug]);

        return view('admin', compact('memorials', 'memorial', 'mobileUrl'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:160'],
        ]);

        $baseSlug = Str::slug($validated['full_name']) ?: 'homenaje';
        $slug = $baseSlug;
        $counter = 2;
        while (Memorial::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        Memorial::query()->update(['is_default' => false]);

        $memorial = Memorial::create([
            'slug' => $slug,
            'full_name' => $validated['full_name'],
            'short_name' => Str::of($validated['full_name'])->explode(' ')->take(2)->implode(' '),
            'brand_name' => 'Recuerdo Eterno',
            'funeral_home_name' => 'Memorial San Ángel',
            'disposition_type' => 'Cremación',
            'visits' => 1,
            'is_default' => true,
        ]);

        return redirect()
            ->route('admin.index', ['slug' => $memorial->slug])
            ->with('toast', 'Nuevo homenaje creado.');
    }

    public function update(Request $request, Memorial $memorial): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:160'],
            'short_name' => ['nullable', 'string', 'max:80'],
            'funeral_home_name' => ['nullable', 'string', 'max:120'],
            'brand_name' => ['nullable', 'string', 'max:100'],
            'birth_year' => ['nullable', 'string', 'max:10'],
            'birth_place' => ['nullable', 'string', 'max:120'],
            'birth_date' => ['nullable', 'string', 'max:30'],
            'death_year' => ['nullable', 'string', 'max:10'],
            'death_place' => ['nullable', 'string', 'max:120'],
            'death_date' => ['nullable', 'string', 'max:30'],
            'age_text' => ['nullable', 'string', 'max:40'],
            'service_title' => ['nullable', 'string', 'max:180'],
            'service_city' => ['nullable', 'string', 'max:120'],
            'service_date' => ['nullable', 'string', 'max:30'],
            'service_time' => ['nullable', 'string', 'max:30'],
            'disposition_type' => ['nullable', 'string', 'max:80'],
            'disposition_place' => ['nullable', 'string', 'max:160'],
            'disposition_date' => ['nullable', 'string', 'max:30'],
            'short_url_label' => ['nullable', 'string', 'max:160'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        $isDefault = $request->boolean('is_default');
        if ($isDefault) {
            Memorial::where('id', '!=', $memorial->id)->update(['is_default' => false]);
        }

        $validated['is_default'] = $isDefault;
        $memorial->update($validated);

        return redirect()
            ->route('admin.index', ['slug' => $memorial->slug])
            ->with('toast', 'Cambios guardados y sincronizados.');
    }

    public function togglePhoto(MemorialPhoto $photo): RedirectResponse
    {
        $photo->update(['is_visible' => !$photo->is_visible]);

        return back()->with('toast', $photo->is_visible ? 'Fotografía visible.' : 'Fotografía ocultada.');
    }

    public function destroyPhoto(MemorialPhoto $photo): RedirectResponse
    {
        if (str_starts_with($photo->url, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $photo->url));
        }
        $photo->delete();

        return back()->with('toast', 'Fotografía eliminada.');
    }

    public function toggleCondolence(MemorialCondolence $condolence): RedirectResponse
    {
        $condolence->update(['is_visible' => !$condolence->is_visible]);

        return back()->with('toast', $condolence->is_visible ? 'Condolencia visible.' : 'Condolencia ocultada.');
    }

    public function destroyCondolence(MemorialCondolence $condolence): RedirectResponse
    {
        $condolence->delete();

        return back()->with('toast', 'Condolencia eliminada.');
    }
}
