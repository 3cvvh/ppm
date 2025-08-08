  <div class="fixed inset-y-0 left-0 w-64 bg-gray-900 text-white transition-transform duration-300 ease-in-out">
        <div class="flex items-center justify-center h-16 bg-gray-800">
            <span class="text-xl font-semibold">Dashboard Pelapor</span>
        </div>
        <nav class="mt-6">
            <div class="px-4 py-3">
                <a href="/dashboard/pelapor/pengaduan" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-800 rounded-lg">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    Laporan
                </a>
            </div>
            <div class="px-4 py-3">
                <a href="/dashboard/pelapor" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-800 rounded-lg">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    ajukan laporan
                </a>
            </div>
        </nav>
        <div class="absolute bottom-0 w-full">
            <form action="{{ route('logout') }}" method="post" class="p-4">
                @csrf
                <button  type="submit" class="w-full px-4 py-2 text-sm bg-red-600 hover:bg-red-700 text-white rounded-lg">
                    Logout
                </button>
            </form>
        </div>
    </div>