@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Riwayat & Revisi Pendaftaran</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @forelse($riwayat as $item)
        <div class="border rounded-lg p-4 mb-4 shadow-sm">
            <p class="font-semibold">{{ $item->ormawa->nama ?? 'Ormawa' }}</p>
            <p class="text-sm text-gray-600">Status: {{ $item->status ?? '-' }}</p>
        </div>
    @empty
        <p class="text-gray-500">Belum ada riwayat pendaftaran.</p>
    @endforelse
</div>
@endsection