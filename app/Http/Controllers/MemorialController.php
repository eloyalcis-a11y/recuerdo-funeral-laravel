<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCondolenceRequest;
use App\Http\Requests\StorePhotoRequest;
use App\Http\Resources\MemorialStateResource;
use App\Models\Memorial;
use App\Services\MemorialService;
use App\Services\QrCodeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MemorialController extends Controller
{
    public function __construct(
        private readonly MemorialService $memorialService,
        private readonly QrCodeService $qrCodeService,
    ) {}

    public function portal(): View
    {
        $memorial = $this->memorialService->resolve();
        $memorial->load(['visiblePhotos', 'visibleCondolences']);
        $mobileUrl = route('memorial.movil', ['slug' => $memorial->slug]);
        $qrDataUri = $this->qrCodeService->svgDataUri($mobileUrl);

        return view('portal', compact('memorial', 'mobileUrl', 'qrDataUri'));
    }

    public function pantalla(?string $slug = null): View
    {
        $memorial = $this->memorialService->resolve($slug);
        $memorial->load(['visiblePhotos', 'visibleCondolences']);
        $mobileUrl = route('memorial.movil', ['slug' => $memorial->slug]);
        $qrDataUri = $this->qrCodeService->svgDataUri($mobileUrl);

        return view('pantalla', compact('memorial', 'mobileUrl', 'qrDataUri'));
    }

    public function movil(?string $slug = null): View
    {
        $memorial = $this->memorialService->resolve($slug);
        $memorial->load(['visiblePhotos', 'visibleCondolences']);
        $participants = $memorial->participantsCount();
        $mobileUrl = route('memorial.movil', ['slug' => $memorial->slug]);

        return view('movil', compact('memorial', 'participants', 'mobileUrl'));
    }

    public function state(Memorial $memorial): MemorialStateResource
    {
        $memorial->load(['visiblePhotos', 'visibleCondolences']);

        return new MemorialStateResource($memorial);
    }

    public function registerVisit(Memorial $memorial): JsonResponse
    {
        $memorial->increment('visits');

        return response()->json([
            'visits' => $memorial->visits,
            'participants' => $memorial->participantsCount(),
        ]);
    }

    public function storePhoto(StorePhotoRequest $request, Memorial $memorial): RedirectResponse
    {
        $validated = $request->validated();

        $this->memorialService->addPhotos(
            $memorial,
            $request->file('photos'),
            $validated['author_name'],
            $validated['relationship'] ?? null,
            $validated['caption'] ?? null,
        );

        return redirect()
            ->route('memorial.movil', ['slug' => $memorial->slug])
            ->with('toast', '¡Fotografía enviada a la pantalla de recepción!');
    }

    public function storeCondolence(StoreCondolenceRequest $request, Memorial $memorial): RedirectResponse
    {
        $validated = $request->validated();

        $this->memorialService->addCondolence(
            $memorial,
            $validated['author_name'],
            $validated['relationship'] ?? null,
            $validated['message'],
        );

        return redirect()
            ->route('memorial.movil', ['slug' => $memorial->slug])
            ->with('toast', '¡Condolencia enviada a la pantalla de recepción!');
    }
}
