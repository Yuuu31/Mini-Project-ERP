@props(['kolom', 'baris'])

<div class="overflow-x-auto rounded-2xl bg-white shadow-sm ring-1 ring-gray-100">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left text-gray-500">
            <tr>
                @foreach ($kolom as $k)
                    <th class="px-4 py-3 font-medium">{{ $k }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($baris as $row)
                <tr class="hover:bg-gray-50">
                    @foreach ($row as $cell)
                        <td class="px-4 py-3 text-gray-800">{{ $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($kolom) }}" class="px-4 py-8 text-center text-gray-500">Belum ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
