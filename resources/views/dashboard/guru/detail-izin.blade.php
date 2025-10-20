@extends('layouts.guru-app')

@section('title', 'Detail Izin')

<div class="py-6">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow rounded-lg p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-medium text-gray-900">Detail Pengajuan Izin</h3>
                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                    @if($izin->status === 'disetujui') bg-green-100 text-green-800
                    @elseif($izin->status === 'ditolak') bg-red-100 text-red-800
                    @else bg-yellow-100 text-yellow-800 @endif">
                    {{ ucfirst($izin->status) }}
                </span>
            </div>
            
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Jenis Pengajuan</h4>
                    <p class="mt-1 text-sm text-gray-900">{{ ucfirst($izin->jenis) }}</p>
                </div>
                
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Tanggal</h4>
                    <p class="mt-1 text-sm text-gray-900">{{ $izin->tanggal_mulai->format('d F Y') }} - {{ $izin->tanggal_selesai->format('d F Y') }}</p>
                </div>
                
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Alasan</h4>
                    <p class="mt-1 text-sm text-gray-900">{{ $izin->alasan }}</p>
                </div>
                
                @if($izin->bukti_file)
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Bukti</h4>
                    <div class="mt-1">
                        @if(pathinfo($izin->bukti_file, PATHINFO_EXTENSION) === 'pdf')
                            <a href="{{ asset('storage/' . $izin->bukti_file) }}" target="_blank" class="text-blue-600 hover:text-blue-900">
                                Lihat File PDF
                            </a>
                        @else
                            <a href="{{ asset('storage/' . $izin->bukti_file) }}" target="_blank">
                                <img src="{{ asset('storage/' . $izin->bukti_file) }}" alt="Bukti Izin" class="w-32 h-32 object-cover rounded border">
                            </a>
                        @endif
                    </div>
                </div>
                @endif
                
                @if($izin->catatan)
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Catatan dari Admin</h4>
                    <p class="mt-1 text-sm text-gray-900">{{ $izin->catatan }}</p>
                </div>
                @endif
                
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Tanggal Pengajuan</h4>
                    <p class="mt-1 text-sm text-gray-900">{{ $izin->created_at->format('d F Y H:i:s') }}</p>
                </div>
            </div>
            
            <div class="mt-6 flex justify-end">
                <a href="{{ route('izin.sakit') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Kembali
                </a>
            </div>
        </div>
    </div>
</div>