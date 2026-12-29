<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Pending document review') }}</h2>
    </x-slot>

    <div class="py-6" x-data="{ showRejectModal: false, rejectUrl: '' }" @keydown.escape.window="showRejectModal = false">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 rounded-md bg-green-50 p-4 text-green-800">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-4 rounded-md bg-red-50 p-4 text-red-800">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto p-6">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-left">
                            <tr>
                                <th class="px-4 py-3 font-medium">{{ __('Athlete') }}</th>
                                <th class="px-4 py-3 font-medium">{{ __('Document') }}</th>
                                <th class="px-4 py-3 font-medium">{{ __('File') }}</th>
                                <th class="px-4 py-3 font-medium">{{ __('Uploaded by') }}</th>
                                <th class="px-4 py-3 font-medium">{{ __('Date') }}</th>
                                <th class="px-4 py-3 font-medium">{{ __('Review') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($documents as $document)
                                <tr>
                                    <td class="px-4 py-3">{{ $document->student->nomDeportista }}</td>
                                    <td class="px-4 py-3">{{ $document->document_type_label }}{{ $document->other_detail ? ': '.$document->other_detail : '' }}</td>
                                    <td class="px-4 py-3"><a class="text-indigo-700 underline" href="{{ route('student-documents.download', $document) }}">{{ $document->original_name }}</a></td>
                                    <td class="px-4 py-3">{{ $document->uploader->name ?? '—' }}</td>
                                    <td class="px-4 py-3">{{ $document->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-wrap gap-2">
                                            <form method="POST" action="{{ route('student-documents.review', $document) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="approved">
                                                <button class="rounded-xl bg-green-600 px-4 py-2 font-bold text-white transition hover:bg-green-700" type="submit">{{ __('Approve') }}</button>
                                            </form>
                                            <button type="button"
                                                @click="rejectUrl = '{{ route('student-documents.review', $document) }}'; showRejectModal = true; $nextTick(() => { $refs.reviewNote.value = ''; $refs.reviewNote.focus() })"
                                                class="rounded-xl border border-red-100 bg-red-50 px-4 py-2 font-bold text-red-700 transition hover:bg-red-100">
                                                {{ __('Reject') }}
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">{{ __('No documents are pending review.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $documents->links() }}</div>
                </div>
            </div>
        </div>

        <div x-cloak x-show="showRejectModal" x-transition class="fixed inset-0 z-[120] overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="reject-document-title">
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="showRejectModal = false"></div>
            <div class="relative flex min-h-screen items-center justify-center p-4">
                <div class="w-full max-w-lg overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-2xl" @click.stop>
                    <div class="flex items-start gap-4 border-b border-gray-100 px-6 py-5">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-red-50 text-red-600">
                            <i class="bi bi-file-earmark-x text-xl"></i>
                        </span>
                        <div>
                            <h3 id="reject-document-title" class="text-lg font-black text-gray-900">{{ __('Reject Document') }}</h3>
                            <p class="mt-1 text-sm text-gray-500">{{ __('Please provide a reason for the rejection so the parent can correct it and upload it again.') }}</p>
                        </div>
                    </div>

                    <form :action="rejectUrl" method="POST" class="p-6">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="rejected">
                        <label for="review_note" class="mb-2 block text-sm font-bold text-gray-700">{{ __('Reject reason') }}</label>
                        <textarea id="review_note" x-ref="reviewNote" name="review_note" rows="4" maxlength="2000" required
                            placeholder="{{ __('Write what the parent needs to correct...') }}"
                            class="block w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-club-primary focus:ring-club-primary"></textarea>

                        <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                            <button type="button" @click="showRejectModal = false"
                                class="rounded-xl border border-gray-200 bg-white px-5 py-2.5 text-sm font-bold text-gray-700 transition hover:bg-gray-50">
                                {{ __('Cancel') }}
                            </button>
                            <button type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-black text-white transition hover:bg-red-700">
                                <i class="bi bi-x-circle"></i>
                                {{ __('Confirm rejection') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
