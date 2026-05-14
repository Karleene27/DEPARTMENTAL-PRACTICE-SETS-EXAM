@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h2 class="text-xl font-bold">Blood Report</h2>
    <div class="my-4">
        <a href="{{ route('report.pdf') }}" class="bg-red-500 text-white px-3 py-1 rounded">PDF</a>
        <a href="{{ route('report.excel') }}" class="bg-green-500 text-white px-3 py-1 rounded">Excel</a>
    </div>

    <div class="grid grid-cols-5 gap-2 mb-4">
        <div class="bg-gray-100 p-2">Total Records: {{ $totalRecords }}</div>
        <div class="bg-gray-100 p-2">Total Bags: {{ $totalBags }}</div>
        <div class="bg-gray-100 p-2">Available: {{ $available }}</div>
        <div class="bg-gray-100 p-2">Used: {{ $used }}</div>
        <div class="bg-gray-100 p-2">Expired: {{ $expired }}</div>
    </div>

    <table class="w-full border">
        <thead class="bg-gray-200">
            <tr><th>Blood Type</th><th>Total Bags</th><th>Available</th><th>Used</th><th>Expired</th></tr>
        </thead>
        <tbody>
            @foreach($summary as $type => $data)
            <tr>
                <td>{{ $type }}</td>
                <td>{{ $data['total'] }}</td>
                <td>{{ $data['avail'] }}</td>
                <td>{{ $data['used'] }}</td>
                <td>{{ $data['expired'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection