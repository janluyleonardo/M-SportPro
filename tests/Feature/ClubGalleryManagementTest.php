<?php

namespace Tests\Feature;

use App\Models\Club;
use App\Models\ClubGalleryItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ClubGalleryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_upload_content_and_members_see_active_gallery_items(): void
    {
        Storage::fake('public');
        $club = Club::create(['name' => 'Club A']);
        $admin = $this->makeUser($club, 'Admin');

        $this->actingAs($admin)->post(route('gallery.manage.store'), [
            'title' => 'Entrenamiento del equipo',
            'caption' => 'Preparación para el torneo.',
            'media_file' => UploadedFile::fake()->image('entrenamiento.jpg'),
        ])->assertRedirect(route('gallery.manage.index'));

        $item = ClubGalleryItem::firstOrFail();
        $this->assertSame($club->id, $item->club_id);
        $this->assertSame('image', $item->media_type);
        Storage::disk('public')->assertExists($item->file_path);

        $this->get(route('gallery.manage.index'))
            ->assertOk()
            ->assertSee('Agregar contenido')
            ->assertSee('Entrenamiento del equipo');

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Entrenamiento del equipo')
            ->assertSee(url('storage/' . $item->file_path), false);
    }

    public function test_admin_can_manage_embed_activation_and_deletion(): void
    {
        Storage::fake('public');
        $club = Club::create(['name' => 'Club A']);
        $admin = $this->makeUser($club, 'Admin');

        $this->actingAs($admin)->post(route('gallery.manage.store'), [
            'title' => 'Publicación del equipo',
            'media_file' => UploadedFile::fake()->image('equipo.jpg'),
        ])->assertRedirect(route('gallery.manage.index'));

        $item = ClubGalleryItem::firstOrFail();
        $originalFile = $item->file_path;

        $this->get(route('gallery.manage.edit', $item))
            ->assertOk()
            ->assertSee('Editar contenido');

        $this->put(route('gallery.manage.update', $item), [
            'title' => 'Publicación actualizada',
            'embed_url' => 'https://www.instagram.com/reel/ABC123/',
        ])->assertRedirect(route('gallery.manage.index'));

        $item->refresh();
        $this->assertSame('instagram', $item->embed_provider);
        $this->assertSame('https://www.instagram.com/reel/ABC123/', $item->embed_url);
        Storage::disk('public')->assertExists($originalFile);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('data-instgrm-permalink="https://www.instagram.com/reel/ABC123/"', false);

        $this->patch(route('gallery.manage.toggle', $item))->assertRedirect(route('gallery.manage.index'));
        $item->refresh();
        $this->assertFalse($item->is_active);
        $this->get(route('dashboard'))->assertDontSee('Publicación actualizada');

        $this->delete(route('gallery.manage.destroy', $item))->assertRedirect(route('gallery.manage.index'));
        $this->assertDatabaseMissing('club_gallery_items', ['id' => $item->id]);
        Storage::disk('public')->assertMissing($originalFile);
    }

    public function test_facebook_post_url_is_rendered_as_an_official_embed(): void
    {
        $club = Club::create(['name' => 'Club A']);
        $admin = $this->makeUser($club, 'Admin');

        $this->actingAs($admin)->post(route('gallery.manage.store'), [
            'title' => 'Resultado del partido',
            'embed_url' => 'https://www.facebook.com/club-a/posts/123456',
        ])->assertRedirect(route('gallery.manage.index'));

        $item = ClubGalleryItem::firstOrFail();
        $this->assertSame('facebook', $item->embed_provider);
        $this->assertStringStartsWith('https://www.facebook.com/plugins/post.php?', $item->embed_url);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee(e($item->embed_url), false);
    }

    public function test_admin_cannot_save_an_embed_url_from_an_unapproved_host(): void
    {
        $club = Club::create(['name' => 'Club A']);
        $admin = $this->makeUser($club, 'Admin');

        $this->actingAs($admin)
            ->post(route('gallery.manage.store'), [
                'embed_url' => 'https://example.com/untrusted-content',
            ])
            ->assertSessionHasErrors('embed_url');

        $this->assertDatabaseCount('club_gallery_items', 0);
    }

    public function test_admin_cannot_manage_another_clubs_gallery_item(): void
    {
        $club = Club::create(['name' => 'Club A']);
        $otherClub = Club::create(['name' => 'Club B']);
        $admin = $this->makeUser($club, 'Admin');
        $item = ClubGalleryItem::withoutGlobalScope('club')->create([
            'club_id' => $otherClub->id,
            'title' => 'Contenido privado',
            'media_type' => 'image',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('gallery.manage.edit', $item))
            ->assertNotFound();
    }

    public function test_non_admin_cannot_open_gallery_management(): void
    {
        $club = Club::create(['name' => 'Club A']);
        $parent = $this->makeUser($club, 'Padre');
        ClubGalleryItem::create([
            'club_id' => $club->id,
            'title' => 'Publicación para los integrantes',
            'media_type' => 'image',
            'file_path' => 'club-gallery/' . $club->id . '/publicacion.jpg',
            'file_mime' => 'image/jpeg',
            'is_active' => true,
        ]);

        $this->actingAs($parent)
            ->get(route('gallery.manage.index'))
            ->assertForbidden();

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Publicación para los integrantes');
    }

    private function makeUser(Club $club, string $roleName): User
    {
        $user = User::factory()->create([
            'club_id' => $club->id,
            'must_change_password' => false,
        ]);
        $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        $user->assignRole($role);

        return $user;
    }
}
