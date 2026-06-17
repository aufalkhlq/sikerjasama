@extends('app')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-semibold mb-1">Pelaporan Aktivitas Kerjasama</h2>
            <p class="text-sm text-gray-500 mb-4">Laporkan progres pelaksanaan kerjasama yang telah disetujui.</p>

            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-4 py-2 text-left font-medium text-gray-500">Judul Kerjasama</th>
                        <th class="px-4 py-2 text-left font-medium text-gray-500">Progres Tervalidasi</th>
                        <th class="px-4 py-2 text-left font-medium text-gray-500 w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($proposals as $proposal)
                        <tr class="border-b">
                            <td class="px-4 py-3">{{ $proposal->name }}</td>
                            <td class="px-4 py-3">
                                @php($progress = $proposal->total ?? 0)
                                <div class="w-full bg-gray-200 rounded-full h-2 mb-1">
                                    <div class="bg-blue-500 h-2 rounded-full" style="width: {{ $progress }}%"></div>
                                </div>
                                <span class="text-xs text-gray-600">{{ $progress }}% Tervalidasi</span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <button
                                    class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-md focus:outline-none"
                                    onclick="openProgressModal({{ $proposal->id }}, '{{ addslashes($proposal->name) }}')"
                                >
                                    Lapor Progres
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-4 text-center text-gray-500">Belum ada kerjasama.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="progressModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 hidden">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-xl">
        <div class="flex items-center justify-between px-6 py-4 border-b">
            <h3 class="text-lg font-semibold">Form Laporan Progres</h3>
            <button class="text-gray-400 hover:text-gray-600" onclick="closeProgressModal()">&times;</button>
        </div>
        <form id="progressForm" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="px-6 py-4 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul Kerjasama</label>
                    <p id="proposalTitle" class="text-sm text-gray-900 font-semibold"></p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">List Kegiatan yang Dilakukan</label>
                    <textarea name="activities" rows="4" class="w-full border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring focus:border-blue-500" required></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Update Persentase Progres (%)</label>
                    <input type="number" name="progress" min="0" max="100" class="w-full border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring focus:border-blue-500" placeholder="0-100" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bukti Dokumentasi (PDF)</label>
                    <input type="file" name="evidence" accept="application/pdf" class="text-sm">
                </div>
            </div>
            <div class="px-6 py-4 border-t flex justify-end">
                <button type="button" class="mr-3 px-4 py-2 text-sm rounded-md border" onclick="closeProgressModal()">Batal</button>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md">
                    Kirim Laporan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openProgressModal(id, title) {
        const form = document.getElementById('progressForm');
        form.action = '{{ url('cooperation-progress') }}/' + id;
        document.getElementById('proposalTitle').textContent = title;
        document.getElementById('progressModal').classList.remove('hidden');
    }

    function closeProgressModal() {
        document.getElementById('progressModal').classList.add('hidden');
    }
</script>
@endsection
