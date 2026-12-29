<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}"
                    class="header-back-button p-2 bg-gray-200 rounded-lg text-gray-700 hover:bg-gray-300 transition-colors">
                    <i class="bi bi-arrow-left"></i> {{ __('Back') }}
                </a>
                <div class="flex items-center gap-3">
                    <div class="rounded-xl bg-blue-50 p-2.5 text-club-primary"><i class="bi bi-images text-xl"></i></div>
                    <div>
                        <h2 class="text-2xl font-bold leading-tight text-gray-900">Administrar galería</h2>
                        <p class="mt-0.5 text-sm text-gray-500">Publica fotos y videos para los integrantes de tu club.</p>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <h3 class="mb-5 flex items-center text-lg font-bold text-gray-900">
                    <i class="bi bi-plus-circle mr-2 text-club-primary"></i>Agregar contenido
                </h3>
                @include('gallery.manage._form', ['galleryItem' => null])
            </section>

            <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-gray-100 px-6 py-5">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Contenido de la galería</h3>
                        <p class="mt-1 text-sm text-gray-500">El contenido activo aparece en el dashboard del club.</p>
                    </div>
                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-bold text-gray-600">
                        {{ $galleryItems->total() }} elementos
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-gray-500">Contenido</th>
                                <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-gray-500">Tipo / fuente</th>
                                <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-gray-500">Estado</th>
                                <th class="px-5 py-3 text-right text-xs font-bold uppercase tracking-wider text-gray-500">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse($galleryItems as $galleryItem)
                                <tr>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            @if($galleryItem->embed_provider === 'facebook')
                                                <span class="flex h-14 w-20 flex-col items-center justify-center gap-1 rounded-lg bg-blue-50 text-blue-600"
                                                      aria-label="Publicación insertada de Facebook">
                                                    <i class="bi bi-facebook text-xl"></i>
                                                    <span class="text-[9px] font-semibold">Facebook</span>
                                                </span>
                                            @elseif($galleryItem->embed_provider === 'instagram')
                                                <span class="flex h-14 w-20 flex-col items-center justify-center gap-1 rounded-lg bg-pink-50 text-pink-600"
                                                      aria-label="Publicación insertada de Instagram">
                                                    <i class="bi bi-instagram text-xl"></i>
                                                    <span class="text-[9px] font-semibold">Instagram</span>
                                                </span>
                                            @elseif($galleryItem->file_path && $galleryItem->media_type === 'image')
                                                <img src="{{ url('storage/' . $galleryItem->file_path) }}"
                                                     alt="" class="h-14 w-20 rounded-lg border border-gray-200 object-cover">
                                            @else
                                                <span class="flex h-14 w-20 items-center justify-center rounded-lg bg-gray-100 text-gray-500">
                                                    <i class="bi {{ $galleryItem->media_type === 'video' ? 'bi-play-btn' : 'bi-link-45deg' }} text-xl"></i>
                                                </span>
                                            @endif
                                            <div class="min-w-0">
                                                <p class="font-semibold text-gray-900">{{ $galleryItem->title ?: 'Sin título' }}</p>
                                                @if($galleryItem->caption)
                                                    <p class="mt-0.5 max-w-md truncate text-sm text-gray-500">{{ $galleryItem->caption }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-sm text-gray-600">
                                        <span class="font-semibold">{{ $galleryItem->media_type === 'video' ? 'Video' : 'Imagen' }}</span>
                                        @if($galleryItem->embed_provider)
                                            <span class="mt-1 block text-xs text-gray-500">Se muestra desde {{ ucfirst($galleryItem->embed_provider) }}</span>
                                        @elseif($galleryItem->file_path)
                                            <span class="mt-1 block text-xs text-gray-500">Archivo local</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $galleryItem->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">
                                            {{ $galleryItem->is_active ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('gallery.manage.edit', $galleryItem) }}"
                                               class="inline-flex items-center rounded-lg border border-gray-200 px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                                                <i class="bi bi-pencil mr-1"></i>Editar
                                            </a>
                                            <form method="POST" action="{{ route('gallery.manage.toggle', $galleryItem) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex items-center rounded-lg border border-gray-200 px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                                                    <i class="bi {{ $galleryItem->is_active ? 'bi-eye-slash' : 'bi-eye' }} mr-1"></i>
                                                    {{ $galleryItem->is_active ? 'Desactivar' : 'Activar' }}
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('gallery.manage.destroy', $galleryItem) }}"
                                                  onsubmit="return confirm('¿Eliminar este contenido de la galería?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-50">
                                                    <i class="bi bi-trash mr-1"></i>Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-12 text-center text-sm text-gray-500">
                                        Aún no hay contenido administrado en la galería.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($galleryItems->hasPages())
                    <div class="border-t border-gray-100 px-5 py-4">{{ $galleryItems->links() }}</div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
