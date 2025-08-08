@extends('layout.main')
@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-900 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        @if(session('succes')){
    <div class="bg-green-500 text-white p-4 rounded-md mb-4">
        {{ session('succes') }}
    </div>
} 
@endif
        @if(session('loginError')){
    <div class="bg-red-500 text-white p-4 rounded-md mb-4">
        {{ session('loginError') }}
    </div>
} 
@endif
        <div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-white">
                Login ke Akun Anda
            </h2>
        </div>
        <form class="mt-8 space-y-6" action="{{ route('login') }}" method="post">
            @csrf
            <div class="rounded-md shadow-sm -space-y-px">
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-300">Username</label>
                    <input type="text" name="username" id="username" required 
                        class="appearance-none rounded-md relative block w-full px-3 py-2 border border-gray-600 bg-gray-800 placeholder-gray-400 text-white focus:outline-none focus:ring-purple-500 focus:border-purple-500 focus:z-10 sm:text-sm">
                </div>
                <div class="mt-4">
                    <label for="password" class="block text-sm font-medium text-gray-300">Password</label>
                    <input type="password" name="password" id="password" required 
                        class="appearance-none rounded-md relative block w-full px-3 py-2 border border-gray-600 bg-gray-800 placeholder-gray-400 text-white focus:outline-none focus:ring-purple-500 focus:border-purple-500 focus:z-10 sm:text-sm">
                </div>
            </div>

            <div>
                <button type="submit" class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                    Login
                </button>
            </div>
            <div class="text-center text-sm text-gray-400">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="font-medium text-purple-400 hover:text-purple-300">
                    Buat akun baru
                </a>
            </div>
        </form>
    </div>
</div>
@endsection