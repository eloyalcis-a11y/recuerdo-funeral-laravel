<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMemorialRequest;
use App\Http\Requests\UpdateMemorialRequest;
use App\Models\Memorial;
use App\Models\MemorialCondolence;
use App\Models\MemorialPhoto;
use App\Services\MemorialService;
use App\Services\QrCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminMemorialController extends Controller
{
    public function __construct(
        private readonly MemorialService $memorialService,
        private readonly QrCodeService $qrCodeService,
    ) {}

    public function index(?string $slug = null): View
    {
        $memorials = Memorial::orderByDesc('is_default')->orderBy('full_name')->get();
        $memorial = $slug
            ? Memorial::where('slug', $slug)->firstOrFail()
            : ($memorials->firstWhere('is_default', true) ?? $memorials->firstOrFail());

        $memorial->load(['photos', 'condolences']);
        $mobileUrl = route('memorial.movil', ['slug' => $memorial->slug]);
        $qrDataUri = $this->qrCodeService->svgDataUri($mobileUrl);

        return view('admin', compact('memorials', 'memorial', 'mobileUrl', 'qrDataUri'));
    }

    public function store(StoreMemorialRequest $request): RedirectResponse
    {
        $memorial = $this->memorialService->create($request->validated('full_name'));

        return redirect()
            ->route('admin.index', ['slug' => $memorial->slug])
            ->with('toast', 'Nuevo homenaje creado.');
    }

    public function update(UpdateMemorialRequest $request, Memorial $memorial): RedirectResponse
    {
        $this->memorialService->update(
            $memorial,
            $request->validated(),
            $request->boolean('is_default')
        );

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
