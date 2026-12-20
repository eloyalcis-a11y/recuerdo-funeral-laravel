<?php

namespace Tests\Feature;

use App\Models\Memorial;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MemorialTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_render_with_local_qr_and_state_resource(): void
    {
        $memorial = Memorial::firstOrFail();

        $this->get(route('portal'))
            ->assertOk()
            ->assertSee($memorial->full_name)
            ->assertSee('data:image/svg+xml;base64,');

        $this->get(route('memorial.pantalla', $memorial->slug))
            ->assertOk()
            ->assertSee($memorial->full_name)
            ->assertSee('data:image/svg+xml;base64,');

        $this->get(route('memorial.movil', $memorial->slug))
            ->assertOk()
            ->assertSee($memorial->full_name);

        $this->getJson(route('memorial.state', $memorial->slug))
            ->assertOk()
            ->assertJsonStructure(['id', 'slug', 'full_name', 'photos', 'condolences']);
    }

    public function test_guest_can_upload_photo_and_submit_condolence(): void
    {
        Storage::fake('public');
        $memorial = Memorial::firstOrFail();

        $this->post(route('memorial.photos.store', $memorial->slug), [
            'author_name' => 'Ana López',
            'relationship' => 'Prima',
            'caption' => 'Recuerdo especial',
            'photos' => [UploadedFile::fake()->image('recuerdo.jpg')],
        ])->assertRedirect(route('memorial.movil', $memorial->slug));

        $this->assertDatabaseHas('memorial_photos', [
            'memorial_id' => $memorial->id,
            'author_name' => 'Ana López',
            'caption' => 'Recuerdo especial',
        ]);

        $this->post(route('memorial.condolences.store', $memorial->slug), [
            'author_name' => 'Pedro Gómez',
            'relationship' => 'Amigo',
            'message' => 'Siempre en nuestros corazones.',
        ])->assertRedirect(route('memorial.movil', $memorial->slug));

        $this->assertDatabaseHas('memorial_condolences', [
            'memorial_id' => $memorial->id,
            'author_name' => 'Pedro Gómez',
        ]);
    }

    public function test_admin_routes_require_authentication_and_allow_management(): void
    {
        $memorial = Memorial::firstOrFail();

        $this->get(route('admin.index'))->assertRedirect(route('login'));

        $admin = User::where('email', 'admin@recuerdoeterno.mx')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.index', $memorial->slug))
            ->assertOk()
            ->assertSee('Panel de Administración');

        $this->actingAs($admin)
            ->put(route('admin.memorials.update', $memorial->slug), [
                'full_name' => 'Alejandro Morales Actualizado',
                'is_default' => '1',
            ])
            ->assertRedirect(route('admin.index', $memorial->slug));

        $this->assertDatabaseHas('memorials', [
            'id' => $memorial->id,
            'full_name' => 'Alejandro Morales Actualizado',
        ]);
    }
}
