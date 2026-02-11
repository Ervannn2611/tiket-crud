@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Header Section --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">Manajemen Tiket</h1>
            <p class="text-sm text-slate-600 mt-1">Atur ketersediaan, harga, dan jadwal tiket event Anda.</p>
        </div>
        <div class="flex items-center gap-3">
            {{-- View Switcher --}}
            <a href="{{ route('tickets.index', ['view' => request('view') === 'cards' ? null : 'cards']) }}" 
               class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg border border-slate-200 bg-white hover:bg-slate-50 transition-colors shadow-sm text-slate-700">
                @if(request('view') === 'cards')
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                    <span>Tampilan Tabel</span>
                @else
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zM14 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"></path></svg>
                    <span>Tampilan Kartu</span>
                @endif
            </a>
            
            <a href="{{ route('tickets.create') }}" 
               class="inline-flex items-center px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition-all shadow-sm shadow-indigo-200">
                <span class="mr-2 text-lg">+</span> Tambah Tiket
            </a>
        </div>
    </div>

    @if ($tickets->count() === 0)
        <div class="bg-white border border-dashed border-slate-300 rounded-2xl py-20 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-100 text-slate-400 mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
            </div>
            <h3 class="text-lg font-medium text-slate-900">Belum ada tiket</h3>
            <p class="text-slate-500 max-w-xs mx-auto mt-1">Mulai dengan menambahkan tiket pertama Anda untuk event mendatang.</p>
            <div class="mt-6">
                <a href="{{ route('tickets.create') }}" class="inline-flex items-center px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition-all shadow-sm">
                    <span class="mr-2 text-lg">+</span> Tambah Tiket
                </a>
            </div>
        </div>
    @elseif (request('view') === 'cards')
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($tickets as $ticket)
                <div class="group flex flex-col rounded-2xl border border-slate-200 bg-white p-5 hover:shadow-xl hover:shadow-slate-200/50 transition-all duration-300">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-2 bg-indigo-50 rounded-lg text-indigo-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $ticket->status === 'available' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-700' }}">
                            {{ ucfirst(str_replace('_',' ', $ticket->status)) }}
                        </span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">{{ $ticket->title }}</h3>
                    <p class="mt-2 text-sm text-slate-600 line-clamp-2 leading-relaxed h-10">{{ $ticket->description }}</p>
                    <div class="mt-6 pt-5 border-t border-slate-100 space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">Harga</span>
                            <span class="font-bold text-slate-900">Rp {{ number_format($ticket->price, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">Stok</span>
                            <span class="font-medium {{ $ticket->stock < 10 ? 'text-red-600' : 'text-slate-900' }}">{{ $ticket->stock }} unit</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">Jadwal</span>
                            <span class="font-medium text-slate-900">{{ $ticket->event_date->format('d M Y, H:i') }}</span>
                        </div>
                    </div>
                    <div class="mt-6 flex gap-2">
                        <a href="{{ route('tickets.edit', $ticket) }}" class="flex-1 text-center px-4 py-2 rounded-lg bg-slate-100 text-slate-900 text-sm font-medium hover:bg-slate-200 transition-colors">Edit</a>
                        <form method="POST" action="{{ route('tickets.destroy', $ticket) }}" onsubmit="return confirm('Hapus tiket ini?')" class="flex-none">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 rounded-lg border border-red-200 text-red-600 hover:bg-red-50 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-600 font-medium border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">Informasi Tiket</th>
                            <th class="px-6 py-4">Harga</th>
                            <th class="px-6 py-4">Stok</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($tickets as $ticket)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-900">{{ $ticket->title }}</div>
                                    <div class="text-[10px] uppercase tracking-wider text-slate-400 mt-0.5">{{ $ticket->event_date->format('d M Y • H:i') }}</div>
                                </td>
                                <td class="px-6 py-4 font-semibold text-slate-800 italic">Rp {{ number_format($ticket->price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $ticket->stock }} Unit</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-1.5 py-1 px-2.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        {{ ucfirst($ticket->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end items-center gap-3">
                                        <a href="{{ route('tickets.edit', $ticket) }}" class="text-indigo-600 hover:text-indigo-900 font-semibold">Edit</a>
                                        <form method="POST" action="{{ route('tickets.destroy', $ticket) }}" onsubmit="return confirm('Hapus tiket ini?')">
                                            @csrf @method('DELETE')
                                            <button class="text-red-500 hover:text-red-700 font-medium underline underline-offset-4">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="mt-8">
        {{ $tickets->links() }}
    </div>
</div>
@endsection
