<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="rounded-xl bg-blue-50 p-2.5 text-club-primary"><i class="bi bi-pencil-square text-xl"></i></div>
            <div>
                <h2 class="text-2xl font-bold leading-tight text-gray-900">Editar contenido</h2>
                <p class="mt-0.5 text-sm text-gray-500">Actualiza el archivo, el enlace o la descripción de la publicación.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                @include('gallery.manage._form', ['galleryItem' => $galleryItem])
            </section>
        </div>
    </div>
</x-app-layout>
