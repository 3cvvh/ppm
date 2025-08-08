@extends('layout.main')
@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-900 via-gray-800 to-gray-900">
    <!-- Hero Section -->
    <div class="relative overflow-hidden bg-gradient-to-r from-violet-950 via-purple-900 to-blue-950">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,...')] opacity-30"></div>
        <div class="container mx-auto px-4 py-24 relative">
            <div class="flex items-center justify-between gap-8">
                <div class="max-w-2xl space-y-8 backdrop-blur-sm p-8 rounded-3xl bg-white/5">
                    <h1 class="text-6xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-blue-400">
                        Sistem Pengaduan Masyarakat
                    </h1>
                    <p class="text-2xl text-gray-300 leading-relaxed">Sampaikan laporan Anda kepada kami dengan mudah dan aman</p>
                    <a href="{{ route('login') }}" class="group inline-flex items-center gap-2 bg-gradient-to-r from-purple-500 to-blue-500 px-8 py-4 rounded-xl font-semibold text-white hover:shadow-lg hover:shadow-purple-500/30 transition-all duration-300">
                        Masuk untuk Melapor
                        <svg class="w-5 h-5 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>
                </div>
                
                <!-- Right Side Stats -->
                <div class="hidden lg:block">
                    <div class="relative">
                        <!-- Decorative Elements -->
                        <div class="absolute -top-10 -right-10 w-72 h-72 bg-purple-500/10 rounded-full blur-3xl"></div>
                        <div class="absolute -bottom-10 -left-10 w-72 h-72 bg-blue-500/10 rounded-full blur-3xl"></div>
                        
                        <!-- Stats Cards -->
                        <div class="relative grid grid-cols-2 gap-4">
                            <div class="bg-white/10 backdrop-blur-sm p-6 rounded-2xl border border-white/10">
                                <div class="text-3xl font-bold text-white mb-2">1.2K+</div>
                                <div class="text-gray-400">Laporan Terselesaikan</div>
                            </div>
                            <div class="bg-white/10 backdrop-blur-sm p-6 rounded-2xl border border-white/10">
                                <div class="text-3xl font-bold text-white mb-2">24/7</div>
                                <div class="text-gray-400">Layanan Support</div>
                            </div>
                            <div class="bg-white/10 backdrop-blur-sm p-6 rounded-2xl border border-white/10">
                                <div class="text-3xl font-bold text-white mb-2">15min</div>
                                <div class="text-gray-400">Respon Cepat</div>
                            </div>
                            <div class="bg-white/10 backdrop-blur-sm p-6 rounded-2xl border border-white/10">
                                <div class="text-3xl font-bold text-white mb-2">98%</div>
                                <div class="text-gray-400">Tingkat Kepuasan</div>
                            </div>
                        </div>

                        <!-- Floating Icons -->
                        <div class="absolute -top-4 right-20 animate-bounce-slow">
                            <div class="bg-purple-500/20 backdrop-blur-sm p-4 rounded-2xl">
                                <i class="fas fa-chart-line text-2xl text-purple-400"></i>
                            </div>
                        </div>
                        <div class="absolute -bottom-4 left-20 animate-pulse">
                            <div class="bg-blue-500/20 backdrop-blur-sm p-4 rounded-2xl">
                                <i class="fas fa-check-circle text-2xl text-blue-400"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="container mx-auto px-4 py-24">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="group bg-gradient-to-br from-gray-800 to-gray-900 p-8 rounded-3xl border border-gray-700/50 hover:border-purple-500/50 transition-all duration-500 hover:shadow-xl hover:shadow-purple-500/10">
                <div class="text-purple-400 text-4xl mb-6 group-hover:scale-110 transition-transform">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h3 class="text-2xl font-semibold mb-4 text-white group-hover:text-purple-400 transition-colors">Buat Laporan</h3>
                <p class="text-gray-400 leading-relaxed">Laporkan keluhan atau masalah Anda dengan mudah dan cepat.</p>
            </div>
            <div class="group bg-gradient-to-br from-gray-800 to-gray-900 p-8 rounded-3xl border border-gray-700/50 hover:border-blue-500/50 transition-all duration-500 hover:shadow-xl hover:shadow-blue-500/10">
                <div class="text-blue-400 text-4xl mb-6 group-hover:scale-110 transition-transform">
                    <i class="fas fa-clock"></i>
                </div>
                <h3 class="text-2xl font-semibold mb-4 text-white group-hover:text-blue-400 transition-colors">Tracking Realtime</h3>
                <p class="text-gray-400 leading-relaxed">Pantau status laporan Anda secara langsung.</p>
            </div>
            <div class="group bg-gradient-to-br from-gray-800 to-gray-900 p-8 rounded-3xl border border-gray-700/50 hover:border-indigo-500/50 transition-all duration-500 hover:shadow-xl hover:shadow-indigo-500/10">
                <div class="text-indigo-400 text-4xl mb-6 group-hover:scale-110 transition-transform">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3 class="text-2xl font-semibold mb-4 text-white group-hover:text-indigo-400 transition-colors">Aman & Terpercaya</h3>
                <p class="text-gray-400 leading-relaxed">Data Anda terjamin keamanannya.</p>
            </div>
        </div>
    </div>

    <!-- Recent Reports Section -->
    <div class="container mx-auto px-4 py-24">
        <h2 class="text-4xl font-bold mb-12 text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-blue-400">
            Laporan Terbaru
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($pengaduan as $item)
            <div class="bg-gray-800 p-6 rounded-2xl border border-gray-700 hover:border-purple-500 transition-all duration-300">
                <h3 class="text-xl font-semibold text-white mb-2">{{ $item->judul }}</h3>
                <p class="text-gray-400 mb-4">{{ Str::limit($item->isi_laporan, 100) }}</p>
                <span class="text-sm text-gray-500">Status: 
                    @if($item->status == 'proses')
                        <span class="text-yellow-400">Dalam Proses</span>
                    @elseif($item->status == 'selesai')
                        <span class="text-green-400">Selesai</span>
                    @else
                        <span class="text-red-400">Ditolak</span>
                    @endif
                <span class="text-sm text-gray-500">Dikirim pada: {{ $item->created_at->format('d M Y') }}</span>
            </div>
            @endforeach
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8" id="recent-reports">
            <!-- Reports will be loaded here -->
        </div>
    </div>
</div>



<style>
.animate-bounce-slow {
    animation: bounce 3s infinite;
}
@keyframes bounce {
    0%, 100% { transform: translateY(-25%); animation-timing-function: cubic-bezier(0.8, 0, 1, 1); }
    50% { transform: translateY(0); animation-timing-function: cubic-bezier(0, 0, 0.2, 1); }
}
</style>
@endsection