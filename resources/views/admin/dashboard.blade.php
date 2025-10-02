@extends('layouts.admin')


@section('title', 'Dashboard')


@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="p-6 bg-gray-50 border rounded-xl shadow-sm">
            <h2 class="text-lg font-semibold">Total Anggota</h2>
            <p class="mt-2 text-3xl font-bold text-amber-700">120</p>
        </div>
        <div class="p-6 bg-gray-50 border rounded-xl shadow-sm">
            <h2 class="text-lg font-semibold">Saldo Kas</h2>
            <p class="mt-2 text-3xl font-bold text-green-600">Rp 12.500.000</p>
        </div>
        <div class="p-6 bg-gray-50 border rounded-xl shadow-sm">
            <h2 class="text-lg font-semibold">Program Aktif</h2>
            <p class="mt-2 text-3xl font-bold text-blue-600">4</p>
        </div>
    </div>
@endsection
