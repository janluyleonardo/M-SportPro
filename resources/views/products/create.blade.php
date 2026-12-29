<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <a href="{{ route('products.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
                <i class="bi bi-arrow-left-circle-fill text-2xl"></i>
            </a>
            <h2 class="font-bold text-2xl text-gray-900 leading-tight tracking-tight">
                {{ __('New Product') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="p-10 space-y-8">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-6">
                            @if(auth()->user()->is_super_admin && $clubs->isNotEmpty())
                            <div>
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-2 mb-2 block">{{ __('Club') }}</label>
                                <select name="club_id" class="w-full border-gray-200 rounded-2xl p-4 text-sm font-black text-gray-950 bg-gray-50 focus:bg-white transition-all" required>
                                    <option value="">{{ __('Select a club...') }}</option>
                                    @foreach($clubs as $club)
                                        <option value="{{ $club->id }}">{{ $club->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @endif

                            <div>
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-2 mb-2 block">{{ __('Product Name') }}</label>
                                <input type="text" name="name" class="w-full border-gray-200 rounded-2xl p-4 text-sm font-black text-gray-900 bg-gray-50 focus:bg-white transition-all" placeholder="{{ __('Example: Official Home Jersey') }}" required>
                            </div>

                            <div>
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-2 mb-2 block">{{ __('Description') }}</label>
                                <textarea name="description" rows="3" class="w-full border-gray-200 rounded-2xl p-4 text-xs font-bold text-gray-700 bg-gray-50 focus:bg-white transition-all" placeholder="{{ __('Details, size, material...') }}"></textarea>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-2 mb-2 block">{{ __('Price ($)') }}</label>
                                    <input type="number" name="price" class="w-full border-gray-200 rounded-2xl p-4 text-sm font-black text-gray-900 bg-gray-50 focus:bg-white transition-all" placeholder="50000" required>
                                </div>
                                <div>
                                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-2 mb-2 block">{{ __('Initial Stock') }}</label>
                                    <input type="number" name="stock" class="w-full border-gray-200 rounded-2xl p-4 text-sm font-black text-gray-900 bg-gray-50 focus:bg-white transition-all" placeholder="10" required>
                                </div>
                            </div>

                            <div>
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-2 mb-2 block">{{ __('Product Image') }}</label>
                                <div class="relative group">
                                    <label class="cursor-pointer flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-200 rounded-2xl bg-gray-50 hover:bg-gray-100 transition-all">
                                        <i class="bi bi-cloud-arrow-up text-2xl text-gray-400"></i>
                                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest mt-2">{{ __('Upload Photo') }}</span>
                                        <input type="file" name="image" class="hidden">
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex gap-4 pt-4">
                        <button type="submit" class="flex-[2] py-4 bg-club-primary text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl shadow-indigo-100 hover:scale-[1.02] transition-all active:scale-95">
                            {{ __('Save Product') }}
                        </button>
                        <a href="{{ route('products.index') }}" class="flex-1 py-4 bg-gray-100 text-gray-500 rounded-2xl font-black text-xs uppercase tracking-widest text-center hover:bg-gray-200 transition-all">
                            {{ __('Cancel') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
