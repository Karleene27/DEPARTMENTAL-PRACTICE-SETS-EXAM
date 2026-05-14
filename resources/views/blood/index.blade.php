@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h2 class="text-xl font-bold mb-4">Blood Donations</h2>
    <a href="{{ route('blood.create') }}" class="bg-blue-500 text-white px-3 py-1 rounded">+ Add</a>
    <a href="{{ route('report') }}" class="bg-green-500 text-white px-3 py-1 rounded ml-2">Report</a>

    @if(session('success'))
        <div class="bg-green-100 p-2 my-2">{{ session('success') }}</div>
    @endif

    <table class="w-full border mt-4">
        <thead>
            <tr class="bg-gray-200">
                <th class="p-2">Donor</th><th>Type</th><th>Bags</th><th>Status</th><th>Date</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bloods as $b)
            <tr class="border-b">
                <td class="p-2">{{ $b->donor }}</td>
                <td>{{ $b->type }}</td>
                <td>{{ $b->bags }}</td>
                <td>{{ $b->status }}</td>
                <td>{{ $b->donated_at }}</td>
                <td>
                    <a href="{{ route('blood.edit', $b) }}" class="text-blue-600">Edit</a>
                    <form action="{{ route('blood.destroy', $b) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button class="text-red-600 ml-2" onclick="return confirm('Delete?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection