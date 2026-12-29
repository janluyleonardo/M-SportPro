<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('My athlete\'s documents') }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="rounded-md bg-green-50 p-4 text-green-800">{{ session('success') }}</div>
            @endif

            @if(!$student)
                <div class="rounded-md bg-yellow-50 p-4 text-yellow-800">
                    {{ __('We could not find an athlete linked to your account at this club. Contact the administrator.') }}
                </div>
            @else
                <section class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold">{{ $student->nomDeportista }}</h3>
                    <p class="mt-1 text-sm text-gray-600">{{ __('Upload documents for administrator review. PDF, JPG, and PNG files up to 10 MB are accepted.') }}</p>

                    @if($errors->any())
                        <div class="mt-4 rounded-md bg-red-50 p-4 text-red-800">
                            <ul class="list-disc pl-5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('my-student.documents.store') }}" enctype="multipart/form-data" x-data="{ documentType: @js(old('document_type')) }" class="mt-5 grid gap-4 md:grid-cols-4">
                        @csrf
                        <div>
                            <label for="document_type" class="block text-sm font-medium text-gray-700">{{ __('Document type') }}</label>
                            <select id="document_type" name="document_type" x-model="documentType" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                <option value="">{{ __('Select...') }}</option>
                                @foreach($documentTypes as $value => $label)
                                    <option value="{{ $value }}" @selected(old('document_type') === $value)>{{ __($label) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div x-show="documentType === 'otro'" x-cloak>
                            <label for="other_detail" class="block text-sm font-medium text-gray-700">{{ __('Specify "Other"') }}</label>
                            <input id="other_detail" name="other_detail" type="text" maxlength="100" value="{{ old('other_detail') }}" :required="documentType === 'otro'" :disabled="documentType !== 'otro'" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div>
                            <label for="document_file" class="block text-sm font-medium text-gray-700">{{ __('File') }}</label>
                            <input id="document_file" name="file" type="file" accept=".pdf,.jpg,.jpeg,.png" required class="mt-1 block w-full rounded-lg border border-gray-300 bg-white text-sm text-gray-600 file:mr-3 file:border-0 file:bg-gray-100 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-gray-700 hover:file:bg-gray-200">
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">{{ __('Upload document') }}</button>
                        </div>
                    </form>
                </section>

                <section class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
                    <div class="border-b border-gray-100 px-6 py-5">
                        <h3 class="text-lg font-bold text-gray-900">{{ __('Uploaded documents') }}</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50/80">
                                <tr>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">{{ __('Document') }}</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">{{ __('File') }}</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">{{ __('Status') }}</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">{{ __('Date') }}</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">{{ __('Observation') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @forelse($documents as $document)
                                    <tr class="transition-colors duration-200 hover:bg-blue-50/30">
                                        <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-900">{{ $document->document_type_label }}{{ $document->other_detail ? ': '.$document->other_detail : '' }}</td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm">
                                            <a class="font-semibold text-club-primary hover:underline" href="{{ route('student-documents.download', $document) }}">{{ $document->original_name }}</a>
                                        </td>
                                        <td class="whitespace-nowrap px-6 py-4">
                                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $document->status === 'approved' ? 'bg-green-100 text-green-800' : ($document->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">
                                                {{ $document->status_label }}
                                            </span>
                                        </td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">{{ $document->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-600">{{ $document->review_note ?: '—' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-14 text-center text-gray-500">
                                            <div class="flex flex-col items-center justify-center">
                                                <span class="mb-3 rounded-full bg-gray-100 p-4">
                                                    <i class="bi bi-inbox text-3xl text-gray-400"></i>
                                                </span>
                                                <p class="text-sm font-medium text-gray-700">{{ __('You have not uploaded any documents yet.') }}</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif
        </div>
    </div>
</x-app-layout>
