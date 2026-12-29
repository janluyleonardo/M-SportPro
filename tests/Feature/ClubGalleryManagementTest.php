<?php

namespace Tests\Feature;

use App\Models\Club;
use App\Models\ClubGalleryItem;
use App\Models\Module;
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
            ->assertSee('Entrenamiento del equipo')
            ->assertSee('href="' . route('dashboard') . '"', false)
            ->assertSee('class="header-back-button p-2 bg-gray-200 rounded-lg text-gray-700 hover:bg-gray-300 transition-colors"', false);

        $parent = $this->makeUser($club, 'Padre');
        $this->actingAs($parent)->get(route('dashboard'))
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

        $parent = $this->makeUser($club, 'Padre');
        $this->actingAs($parent)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('data-instgrm-permalink="https://www.instagram.com/reel/ABC123/"', false);

        $this->actingAs($admin)
            ->patch(route('gallery.manage.toggle', $item))
            ->assertRedirect(route('gallery.manage.index'));
        $item->refresh();
        $this->assertFalse($item->is_active);
        $this->actingAs($parent)
            ->get(route('dashboard'))
            ->assertDontSee('Publicación actualizada');

        $this->actingAs($admin);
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

        $parent = $this->makeUser($club, 'Padre');
        $this->actingAs($parent)->get(route('dashboard'))
            ->assertOk()
            ->assertSee(e($item->embed_url), false);
    }

    public function test_facebook_iframe_code_is_accepted_and_normalized(): void
    {
        $club = Club::create(['name' => 'Club A']);
        $admin = $this->makeUser($club, 'Admin');

        $this->actingAs($admin)->post(route('gallery.manage.store'), [
            'embed_url' => '<iframe src="https://www.facebook.com/plugins/post.php?href=https%3A%2F%2Fwww.facebook.com%2Fclub-a%2Fposts%2F123456&amp;show_text=true&amp;width=500" width="500" height="640"></iframe>',
        ])->assertRedirect(route('gallery.manage.index'));

        $item = ClubGalleryItem::firstOrFail();
        $this->assertSame('facebook', $item->embed_provider);
        parse_str(parse_url($item->embed_url, PHP_URL_QUERY) ?? '', $embedQuery);
        $this->assertSame('https://www.facebook.com/club-a/posts/123456', $embedQuery['href'] ?? null);
        $this->assertStringNotContainsString('<iframe', $item->embed_url);
        $this->assertSame(500, $item->embed_width);
        $this->assertSame(640, $item->embed_height);
    }

    public function test_instagram_blockquote_code_is_accepted_and_normalized(): void
    {
        $club = Club::create(['name' => 'Club A']);
        $admin = $this->makeUser($club, 'Admin');

        $this->actingAs($admin)->post(route('gallery.manage.store'), [
            'embed_url' => '<blockquote class="instagram-media" data-instgrm-captioned data-instgrm-permalink="https://www.instagram.com/p/ABC123/?utm_source=ig_embed&amp;utm_campaign=loading" data-instgrm-version="14"><a href="https://www.instagram.com/p/ABC123/">View this post</a></blockquote><script async src="//www.instagram.com/embed.js"></script>',
        ])->assertRedirect(route('gallery.manage.index'));

        $item = ClubGalleryItem::firstOrFail();
        $this->assertSame('instagram', $item->embed_provider);
        $this->assertSame('https://www.instagram.com/p/ABC123/', $item->embed_url);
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
        $module = Module::create([
            'name' => 'Inventario del club',
            'slug' => 'inventory',
        ]);
        $club->modules()->attach($module);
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
            ->assertSee('Publicación para los integrantes')
            ->assertDontSee('Módulos contratados')
            ->assertDontSee('Inventario del club');
    }

    public function test_super_admin_does_not_see_or_access_club_gallery_management(): void
    {
        $superAdmin = User::factory()->create([
            'club_id' => null,
            'is_super_admin' => true,
            'must_change_password' => false,
        ]);
        $superAdmin->assignRole(Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']));

        $this->actingAs($superAdmin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Panel de Control Global')
            ->assertDontSee('Administrar galería');

        $this->get(route('gallery.manage.index'))->assertForbidden();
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
