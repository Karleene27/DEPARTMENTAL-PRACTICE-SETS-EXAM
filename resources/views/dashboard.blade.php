@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h3 class="text-lg font-bold mb-4">Blood Inventory Summary</h3>
                <div class="grid grid-cols-5 gap-4">
                    <div class="bg-blue-100 p-4 rounded">Total Records: {{ $totalRecords }}</div>
                    <div class="bg-green-100 p-4 rounded">Total Bags: {{ $totalBags }}</div>
                    <div class="bg-yellow-100 p-4 rounded">Available: {{ $available }}</div>
                    <div class="bg-red-100 p-4 rounded">Used: {{ $used }}</div>
                    <div class="bg-gray-100 p-4 rounded">Expired: {{ $expired }}</div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('blood.index') }}" class="bg-blue-500 text-white px-4 py-2 rounded">Manage Blood</a>
                    <a href="{{ route('report') }}" class="bg-green-500 text-white px-4 py-2 rounded ml-2">View Report</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection