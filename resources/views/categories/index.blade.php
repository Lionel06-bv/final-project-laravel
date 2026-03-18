<x-app-layout>
    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h1 class="text-2xl font-bold mb-4">Data Kategori</h1>

                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <div style="margin-bottom: 16px;">
                    <a href="{{ route('categories.create') }}" style="background: blue; color: white; padding: 8px 14px; border-radius: 6px; text-decoration: none; display: inline-block;">
                        Tambah Kategori
                    </a>
                </div>

                <table class="w-full mt-4 border">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2">No</th>
                            <th class="border p-2">Nama Kategori</th>
                            <th class="border p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $index => $category)
                            <tr>
                                <td class="border p-2">{{ $index + 1 }}</td>
                                <td class="border p-2">{{ $category->name }}</td>
                                <td class="border p-2">
                                    <a href="{{ route('categories.edit', $category->id) }}" style="background: orange; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; display: inline-block;">
                                        Edit
                                    </a>

                                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Yakin hapus kategori?')" style="background: red; color: white; padding: 6px 12px; border-radius: 6px; border: none; margin-left: 6px;">
                                                Hapus
                                            </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="border p-2 text-center">Belum ada kategori</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>