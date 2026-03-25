<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-100 leading-tight">
            Slider Images
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 rounded-xl border border-green-200 dark:border-green-900/50 bg-green-50 dark:bg-green-900/20 p-4 text-sm text-green-800 dark:text-green-200">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-slate-900 shadow-sm sm:rounded-lg border border-white/10 p-6">
                <div class="font-semibold text-gray-100">Tambah Gambar</div>
                <form class="mt-4 flex flex-col sm:flex-row gap-3" method="POST" action="{{ route('admin.slider.store') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="image" accept="image/*" required class="w-full rounded-lg bg-slate-950/40 text-gray-100 border border-white/15 focus:border-yellow-400 focus:ring-yellow-400 file:me-3 file:rounded-md file:border-0 file:bg-yellow-400 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-black hover:file:bg-yellow-300" />
                    <button class="px-5 py-2.5 rounded-lg bg-yellow-400 text-black font-semibold hover:bg-yellow-300">Upload</button>
                </form>
                @error('image')
                    <div class="mt-2 text-sm text-red-300">{{ $message }}</div>
                @enderror
            </div>

            <div class="mt-6 bg-slate-900 shadow-sm sm:rounded-lg border border-white/10 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-950 text-gray-200">
                            <tr>
                                <th class="text-left font-semibold px-4 py-3">Preview</th>
                                <th class="text-left font-semibold px-4 py-3">Path</th>
                                <th class="text-left font-semibold px-4 py-3">Tanggal</th>
                                <th class="text-right font-semibold px-4 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            @forelse ($images as $img)
                                <tr>
                                    <td class="px-4 py-3">
                                        <img src="{{ asset('storage/'.$img->image_path) }}" alt="Slider" class="h-16 w-28 object-cover rounded-lg border border-white/10" />
                                    </td>
                                    <td class="px-4 py-3 text-gray-200">{{ $img->image_path }}</td>
                                    <td class="px-4 py-3 text-gray-200">{{ $img->created_at->format('d-m-Y H:i') }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex justify-end">
                                            <form method="POST" action="{{ route('admin.slider.destroy', $img) }}" onsubmit="return confirm('Hapus gambar slider ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="px-3 py-2 rounded-lg text-sm border border-red-500/30 text-red-300 hover:bg-red-500/10">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-gray-400">Belum ada gambar slider.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
