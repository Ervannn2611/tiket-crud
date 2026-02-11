@extends('layouts.app')

@section('content')
    <div class="min-h-[85vh] flex flex-col justify-center items-center px-4">
    
        <h1 class="text-2xl font-bold tracking-tight mb-6">Edit Tiket</h1>
        <form method="POST" action="{{ route('tickets.update', $ticket) }}" class="space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm mb-1 text-slate-700">Judul</label>
                <input type="text" name="title" value="{{ old('title', $ticket->title) }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition" />
                @error('title')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm mb-1 text-slate-700">Deskripsi</label>
                <textarea name="description" rows="4" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition">{{ old('description', $ticket->description) }}</textarea>
                @error('description')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm mb-1 text-slate-700">Harga</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price', $ticket->price) }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition" />
                    @error('price')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm mb-1 text-slate-700">Stok</label>
                    <input type="number" name="stock" value="{{ old('stock', $ticket->stock) }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition" />
                    @error('stock')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm mb-1 text-slate-700">Status</label>
                    <select name="status" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition">
                        <option value="draft" {{ old('status', $ticket->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="available" {{ old('status', $ticket->status) === 'available' ? 'selected' : '' }}>Tersedia</option>
                        <option value="sold_out" {{ old('status', $ticket->status) === 'sold_out' ? 'selected' : '' }}>Habis</option>
                    </select>
                    @error('status')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div>
                <label class="block text-sm mb-1 text-slate-700">Tanggal Acara</label>
                <input type="datetime-local" name="event_date" value="{{ old('event_date', $ticket->event_date ? $ticket->event_date->format('Y-m-d\\TH:i') : '') }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition" />
                @error('event_date')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex items-center gap-2 pt-2">
                <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-500 shadow-sm transition">Simpan Perubahan</button>
                <a href="{{ route('tickets.index') }}" class="px-4 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 transition">Batal</a>
            </div>
        </form>
    </div>
@endsection
