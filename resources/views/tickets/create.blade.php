@extends('layouts.app')

@section('content')
{{-- Kontainer utama untuk memposisikan ke tengah --}}
<div class="min-h-[85vh] flex flex-col justify-center items-center px-4">
    
    <div class="w-full max-w-2xl bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        {{-- Header Form --}}
        <div class="px-8 py-6 border-b border-slate-100">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Tambah Tiket</h1>
            <p class="text-sm text-slate-500">Silakan isi formulir di bawah untuk membuat tiket baru.</p>
        </div>

        <form method="POST" action="{{ route('tickets.store') }}" class="p-8 space-y-5">
            @csrf
            
            {{-- Judul --}}
            <div>
                <label class="block text-sm font-medium mb-1.5 text-slate-700">Judul</label>
                <input type="text" name="title" value="{{ old('title') }}" 
                    class="w-full px-3 py-2.5 rounded-lg border border-slate-300 bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition outline-none" 
                    placeholder="Masukkan nama tiket/event" />
                @error('title')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div>
                <label class="block text-sm font-medium mb-1.5 text-slate-700">Deskripsi</label>
                <textarea name="description" rows="4" 
                    class="w-full px-3 py-2.5 rounded-lg border border-slate-300 bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition outline-none resize-none" 
                    placeholder="Tuliskan detail tiket...">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Row Grid: Harga, Stok, Status --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1.5 text-slate-700">Harga</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price') }}" 
                        class="w-full px-3 py-2.5 rounded-lg border border-slate-300 bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition outline-none" />
                    @error('price')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5 text-slate-700">Stok</label>
                    <input type="number" name="stock" value="{{ old('stock') }}" 
                        class="w-full px-3 py-2.5 rounded-lg border border-slate-300 bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition outline-none" />
                    @error('stock')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5 text-slate-700">Status</label>
                    <select name="status" 
                        class="w-full px-3 py-2.5 rounded-lg border border-slate-300 bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition outline-none appearance-none bg-[url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%2224%22%20height%3D%2224%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22%2364748b%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpolyline%20points%3D%226%209%2012%2015%2018%209%22%3E%3C%2Fpolyline%3E%3C%2Fsvg%3E')] bg-[length:1.25rem] bg-[right_0.5rem_center] bg-no-repeat">
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="available" {{ old('status') === 'available' ? 'selected' : '' }}>Tersedia</option>
                        <option value="sold_out" {{ old('status') === 'sold_out' ? 'selected' : '' }}>Habis</option>
                    </select>
                    @error('status')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Tanggal --}}
            <div>
                <label class="block text-sm font-medium mb-1.5 text-slate-700">Tanggal Acara</label>
                <input type="datetime-local" name="event_date" value="{{ old('event_date') }}" 
                    class="w-full px-3 py-2.5 rounded-lg border border-slate-300 bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 transition outline-none" />
                @error('event_date')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Footer Action --}}
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100 mt-4">
                <a href="{{ route('tickets.index') }}" 
                    class="px-5 py-2.5 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 font-medium transition text-sm">
                    Batal
                </a>
                <button type="submit" 
                    class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 font-medium shadow-sm transition text-sm">
                    Simpan Tiket
                </button>
            </div>
        </form>
    </div>
</div>
@endsection