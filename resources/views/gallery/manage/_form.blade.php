@php
    $isEditing = isset($galleryItem) && $galleryItem;
    $formAction = $isEditing
        ? route('gallery.manage.update', $galleryItem)
        : route('gallery.manage.store');
@endphp

<form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="space-y-5">
    @csrf
    @if($isEditing)
        @method('PUT')
    @endif

    <div>
        <label for="title" class="block text-sm font-semibold text-gray-700">Título (opcional)</label>
        <input id="title" name="title" type="text" maxlength="120"
               value="{{ old('title', $galleryItem->title ?? '') }}"
               class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-club-primary focus:ring-club-primary">
        @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="caption" class="block text-sm font-semibold text-gray-700">Descripción (opcional)</label>
        <textarea id="caption" name="caption" rows="3" maxlength="1000"
                  class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-club-primary focus:ring-club-primary">{{ old('caption', $galleryItem->caption ?? '') }}</textarea>
        @error('caption') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="media_file" class="block text-sm font-semibold text-gray-700">
            Imagen o video desde el equipo
        </label>
        <input id="media_file" name="media_file" type="file"
               accept="image/jpeg,image/png,image/gif,image/webp,video/mp4,video/webm"
               class="mt-1 block w-full rounded-xl border border-gray-300 bg-white text-sm text-gray-700 file:mr-4 file:rounded-lg file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:font-semibold file:text-club-primary hover:file:bg-blue-100">
        <p class="mt-1 text-xs text-gray-500">Formatos: JPG, PNG, GIF, WebP, MP4 o WebM. Tamaño máximo: 50 MB.</p>
        @if($isEditing && $galleryItem->file_path)
            <p class="mt-1 text-xs text-gray-600">Si no seleccionas otro archivo, se conservará el actual.</p>
        @endif
        @error('media_file') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="embed_url" class="block text-sm font-semibold text-gray-700">
            Enlace público o código de inserción de Facebook o Instagram (opcional)
        </label>
        <input id="embed_url" name="embed_url" type="text" maxlength="5000"
               value="{{ old('embed_url', $galleryItem->embed_url ?? '') }}"
               placeholder="Pega una URL pública o el código de inserción copiado de la red social"
               class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-club-primary focus:ring-club-primary">
        <p class="mt-1 text-xs text-gray-500">
            Puedes pegar una URL pública o el código de inserción copiado desde Facebook o Instagram. Solo se aceptan publicaciones públicas.
        </p>
        @error('embed_url') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    @error('content')
        <p class="text-sm text-red-600">{{ $message }}</p>
    @enderror

    <div class="flex items-center gap-3">
        <button type="submit" class="inline-flex items-center rounded-xl bg-club-primary px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:opacity-90">
            <i class="bi bi-save mr-2"></i>{{ $isEditing ? 'Guardar cambios' : 'Agregar a la galería' }}
        </button>
        @if($isEditing)
            <a href="{{ route('gallery.manage.index') }}" class="text-sm font-semibold text-gray-600 hover:text-gray-900">Cancelar</a>
        @endif
    </div>
</form>
