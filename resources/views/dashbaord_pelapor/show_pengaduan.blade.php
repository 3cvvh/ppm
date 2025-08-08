@extends('layout.main')
@section('content')
<div class="flex h-screen bg-gray-100">
    <x-sidebar></x-sidebar>
    
    <div class="flex-1 ml-64 p-8">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Riwayat Pengaduan Anda</h1>
            @if(session('pengaduan'))
                <h1>berhasil di kirim</h1>
            @endif
            @if(count($data) > 0)
                <div class="space-y-6">
                    @foreach($data as $pengaduan)
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                            <div class="border-b border-gray-200 p-6">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h2 class="text-xl font-bold text-gray-900">{{ $pengaduan->judul }}</h2>
                                        <div class="mt-2 flex items-center">
                                            <span class="text-sm text-gray-500">
                                                {{ $pengaduan->created_at->format('d F Y, H:i') }}
                                            </span>
                                        </div>
                                    </div>
                                    <span @class([
                                        'px-3 py-1 rounded-full text-sm font-medium',
                                        'bg-yellow-100 text-yellow-800' => $pengaduan->status == 'proses',
                                        'bg-green-100 text-green-800' => $pengaduan->status == 'selesai',
                                        'bg-gray-100 text-gray-800' => $pengaduan->status == 'gagal'
                                    ])>
                                        {{ ucfirst($pengaduan->status) }}
                                    </span>
                                </div>
                            </div>

                            <div class="p-6">
                                <div class="flex space-x-4">
                                    @if($pengaduan->foto)
                                        <div class="flex-shrink-0">
                                            <img src="{{ asset('storage/' . $pengaduan->foto) }}" 
                                                alt="Bukti Pengaduan" 
                                                class="w-32 h-32 object-cover rounded-lg">
                                        </div>
                                    @endif
                                    <div class="flex-1">
                                        <p class="text-gray-700 line-clamp-3">{{ $pengaduan->isi_laporan }}</p>
                                        
                                        @if($pengaduan->tanggapan && $pengaduan->status == 'selesai')
                                            <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                                                <p class="text-sm text-gray-600">
                                                    <span class="font-semibold">Tanggapan:</span> 
                                                    {{ Str::limit($pengaduan->tanggapan, 100) }}
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="mt-4 flex justify-end">
                                    <a href="/dashboard/pelapor/pengaduan/{{ $pengaduan->id }}" 
                                        class="inline-flex items-center text-sm text-blue-600 hover:text-blue-700">
                                        Lihat Detail
                                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12 bg-white rounded-xl shadow">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada pengaduan</h3>
                    <p class="mt-1 text-sm text-gray-500">Mulai buat pengaduan pertama Anda.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection