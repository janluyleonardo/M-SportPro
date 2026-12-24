<?php

namespace App\Http\Controllers;

use App\Models\ClubGalleryItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class ClubGalleryController extends Controller
{
    public function dashboard(): View
    {
        $galleryItems = ClubGalleryItem::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->latest()
            ->get();

        $hasManagedGallery = ClubGalleryItem::query()->exists();

        return view('dashboard', compact('galleryItems', 'hasManagedGallery'));
    }

    public function index(): View
    {
        $this->authorizeClubAdmin();

        $galleryItems = ClubGalleryItem::query()
            ->orderBy('sort_order')
            ->latest()
            ->paginate(10);

        return view('gallery.manage.index', compact('galleryItems'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeClubAdmin();

        $validated = $this->validatedData($request);
        $embed = $this->normalizeEmbedUrl($validated['embed_url'] ?? null);
        $file = $request->file('media_file');
        $filePath = $file?->store('club-gallery/' . $request->user()->club_id, 'public');

        if ($file && !$filePath) {
            throw new RuntimeException('No fue posible guardar el archivo de la galería.');
        }

        ClubGalleryItem::create([
            'club_id' => $request->user()->club_id,
            'title' => $validated['title'] ?? null,
            'caption' => $validated['caption'] ?? null,
            'media_type' => $file ? $this->uploadedMediaType($file) : ($embed['media_type'] ?? 'image'),
            'file_path' => $filePath,
            'file_mime' => $file?->getMimeType(),
            'embed_provider' => $embed['provider'] ?? null,
            'embed_url' => $embed['url'] ?? null,
            'is_active' => true,
        ]);

        return redirect()->route('gallery.manage.index')->with('success', 'Contenido agregado a la galería.');
    }

    public function edit(ClubGalleryItem $galleryItem): View
    {
        $this->authorizeClubAdmin();

        return view('gallery.manage.edit', compact('galleryItem'));
    }

    public function update(Request $request, ClubGalleryItem $galleryItem): RedirectResponse
    {
        $this->authorizeClubAdmin();

        $validated = $this->validatedData($request, $galleryItem);
        $embed = $this->normalizeEmbedUrl($validated['embed_url'] ?? null);
        $file = $request->file('media_file');
        $oldFilePath = $galleryItem->file_path;
        $filePath = $file
            ? $file->store('club-gallery/' . $request->user()->club_id, 'public')
            : $oldFilePath;

        if ($file && !$filePath) {
            throw new RuntimeException('No fue posible guardar el archivo de la galería.');
        }

        $galleryItem->update([
            'title' => $validated['title'] ?? null,
            'caption' => $validated['caption'] ?? null,
            'media_type' => $file
                ? $this->uploadedMediaType($file)
                : ($filePath ? $galleryItem->media_type : $embed['media_type']),
            'file_path' => $filePath,
            'file_mime' => $file ? $file->getMimeType() : $galleryItem->file_mime,
            'embed_provider' => $embed['provider'] ?? null,
            'embed_url' => $embed['url'] ?? null,
        ]);

        if ($file && $oldFilePath) {
            $this->deleteStoredFile($oldFilePath);
        }

        return redirect()->route('gallery.manage.index')->with('success', 'Contenido actualizado.');
    }

    public function toggle(ClubGalleryItem $galleryItem): RedirectResponse
    {
        $this->authorizeClubAdmin();

        $galleryItem->update(['is_active' => !$galleryItem->is_active]);

        return redirect()->route('gallery.manage.index')->with('success', 'Estado de publicación actualizado.');
    }

    public function destroy(ClubGalleryItem $galleryItem): RedirectResponse
    {
        $this->authorizeClubAdmin();

        if ($galleryItem->file_path) {
            $this->deleteStoredFile($galleryItem->file_path);
        }

        $galleryItem->delete();

        return redirect()->route('gallery.manage.index')->with('success', 'Contenido eliminado.');
    }

    private function validatedData(Request $request, ?ClubGalleryItem $galleryItem = null): array
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:120'],
            'caption' => ['nullable', 'string', 'max:1000'],
            'media_file' => [
                $galleryItem ? 'nullable' : 'required_without:embed_url',
                'file',
                'mimetypes:image/jpeg,image/png,image/gif,image/webp,video/mp4,video/webm',
                'max:51200',
            ],
            'embed_url' => [
                'nullable',
                'string',
                'max:2048',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if ($value !== null && $value !== '' && (!is_string($value) || $this->normalizeEmbedUrl($value) === null)) {
                        $fail('Ingresa un enlace HTTPS válido de una publicación de Facebook o Instagram.');
                    }
                },
            ],
        ]);

        if (
            !$request->hasFile('media_file')
            && blank($validated['embed_url'] ?? null)
            && !$galleryItem?->file_path
        ) {
            throw ValidationException::withMessages([
                'media_file' => 'Debes cargar una imagen o video, o agregar un enlace de Facebook o Instagram.',
            ]);
        }

        return $validated;
    }

    private function normalizeEmbedUrl(?string $url): ?array
    {
        if (blank($url) || !filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        $parts = parse_url(trim($url));
        if (
            ($parts['scheme'] ?? null) !== 'https'
            || isset($parts['user'])
            || isset($parts['pass'])
            || isset($parts['port'])
        ) {
            return null;
        }

        $host = strtolower($parts['host'] ?? '');
        $path = $parts['path'] ?? '';

        if (in_array($host, ['instagram.com', 'www.instagram.com'], true)) {
            if (!preg_match('~^/(p|reel|tv)/[A-Za-z0-9_-]+(?:/embed)?/?$~', $path, $matches)) {
                return null;
            }

            $segments = array_slice(explode('/', trim($path, '/')), 0, 2);
            $permalink = 'https://www.instagram.com/' . implode('/', $segments) . '/';

            return [
                'provider' => 'instagram',
                'url' => $permalink,
                'media_type' => $segments[0] === 'reel' || $segments[0] === 'tv' ? 'video' : 'image',
            ];
        }

        $facebookHosts = ['facebook.com', 'www.facebook.com', 'm.facebook.com', 'web.facebook.com', 'fb.watch'];
        if (!in_array($host, $facebookHosts, true)) {
            return null;
        }

        $permalink = trim($url);
        $video = preg_match('~/(reel|videos|watch)(/|$)~i', $path) === 1;

        if (preg_match('~^/plugins/(post|video)\.php$~i', $path, $matches)) {
            parse_str($parts['query'] ?? '', $query);
            $permalink = $query['href'] ?? '';
            if (!is_string($permalink)) {
                return null;
            }

            $permalinkParts = parse_url($permalink);

            if (
                !filter_var($permalink, FILTER_VALIDATE_URL)
                || ($permalinkParts['scheme'] ?? null) !== 'https'
                || !in_array(strtolower($permalinkParts['host'] ?? ''), $facebookHosts, true)
                || in_array($permalinkParts['path'] ?? '', ['', '/'], true)
                || isset($permalinkParts['user'])
                || isset($permalinkParts['pass'])
                || isset($permalinkParts['port'])
            ) {
                return null;
            }

            $video = strtolower($matches[1]) === 'video';
        } elseif ($path === '' || $path === '/') {
            return null;
        }

        $mediaType = $video ? 'video' : 'image';
        $plugin = $video ? 'video' : 'post';
        $embedUrl = 'https://www.facebook.com/plugins/' . $plugin . '.php?' . http_build_query([
            'href' => $permalink,
            'show_text' => 'true',
            'width' => 500,
        ]);

        return [
            'provider' => 'facebook',
            'url' => $embedUrl,
            'media_type' => $mediaType,
        ];
    }

    private function uploadedMediaType($file): string
    {
        return str_starts_with($file->getMimeType(), 'video/') ? 'video' : 'image';
    }

    private function deleteStoredFile(string $path): void
    {
        if (!Storage::disk('public')->delete($path)) {
            throw new RuntimeException('No fue posible eliminar el archivo almacenado de la galería.');
        }
    }

    private function authorizeClubAdmin(): void
    {
        $user = auth()->user();
        abort_unless(
            $user && $user->hasRole('Admin') && !$user->is_super_admin && $user->club_id,
            403,
            'Solo el administrador de un club puede gestionar su galería.'
        );
    }
}
