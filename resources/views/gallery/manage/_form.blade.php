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
        <label for="title" class="block text-sm font-semibold text-gray-700">{{ __('Title (optional)') }}</label>
        <input id="title" name="title" type="text" maxlength="120"
               value="{{ old('title', $galleryItem->title ?? '') }}"
               class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-club-primary focus:ring-club-primary">
        @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="caption" class="block text-sm font-semibold text-gray-700">{{ __('Description (optional)') }}</label>
        <textarea id="caption" name="caption" rows="3" maxlength="1000"
                  class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-club-primary focus:ring-club-primary">{{ old('caption', $galleryItem->caption ?? '') }}</textarea>
        @error('caption') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="media_file" class="block text-sm font-semibold text-gray-700">
            {{ __('Image or video from your device') }}
        </label>
        <input id="media_file" name="media_file" type="file"
               accept="image/jpeg,image/png,image/gif,image/webp,video/mp4,video/webm"
               class="mt-1 block w-full rounded-xl border border-gray-300 bg-white text-sm text-gray-700 file:mr-4 file:rounded-lg file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:font-semibold file:text-blue-800 hover:file:bg-blue-100">
        <p class="mt-1 text-xs text-gray-500">{{ __('Formats: JPG, PNG, GIF, WebP, MP4, or WebM. Maximum size: 50 MB.') }}</p>
        @if($isEditing && $galleryItem->file_path)
            <p class="mt-1 text-xs text-gray-600">{{ __("If you don't select another file, the current one will be kept.") }}</p>
        @endif
        @error('media_file') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="embed_url" class="block text-sm font-semibold text-gray-700">
            {{ __('Public Facebook or Instagram link or embed code (optional)') }}
        </label>
        <input id="embed_url" name="embed_url" type="text" maxlength="5000"
               value="{{ old('embed_url', $galleryItem->embed_url ?? '') }}"
               placeholder="{{ __('Paste a public URL or the embed code copied from the social network') }}"
               class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-club-primary focus:ring-club-primary">
        <p class="mt-1 text-xs text-gray-500">
            {{ __('You can paste a public URL or the embed code copied from Facebook or Instagram. Only public posts are accepted.') }}
        </p>
        @error('embed_url') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    @error('content')
        <p class="text-sm text-red-600">{{ $message }}</p>
    @enderror

    <div class="flex items-center gap-3">
        <button type="submit" class="inline-flex items-center rounded-xl bg-club-primary px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:opacity-90">
            <i class="bi bi-save mr-2"></i>{{ $isEditing ? __('Save changes') : __('Add to gallery') }}
        </button>
        @if($isEditing)
            <a href="{{ route('gallery.manage.index') }}" class="text-sm font-semibold text-gray-600 hover:text-gray-900">{{ __('Cancel') }}</a>
        @endif
    </div>
</form>
