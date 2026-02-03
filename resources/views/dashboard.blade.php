@php
use Illuminate\Support\Facades\Auth;
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="text-white">
                <h1 class="text-4xl font-bold">Halo, {{ Auth::user()->name }}</h1>
                @if(Auth::user()->role === 'admin')
                <ul class="text-l font-medium mt-3">
                    <li class="hover:text-blue-600">Kelola User</li>
                    <li class="hover:text-blue-600">Kelola Buku</li>
                    <li class="hover:text-blue-600">Laporan</li>
                </ul>
                @endif

                @if(Auth::user()->role === 'petugas')
                <ul class="text-l font-medium mt-3">
                    <li class="hover:text-blue-600">Approve Peminjaman</li>
                    <li class="hover:text-blue-600">Pengembalian Buku</li>
                </ul>
                @endif

                @if(Auth::user()->role === 'peminjam')
                <ul class="text-l font-medium mt-3">
                    <li class="hover:text-blue-600">Ajukan Peminjaman</li>
                    <li class="hover:text-blue-600">Status Peminjaman</li>
                </ul>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
