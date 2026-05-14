@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h2 class="text-xl font-bold mb-4">Edit Donation</h2>
    <form method="POST" action="{{ route('blood.update', $blood) }}">
        @csrf @method('PUT')
        <input type="text" name="donor" value="{{ $blood->donor }}" class="border p-2 w-full mb-2" required>
        <select name="type" class="border p-2 w-full mb-2" required>
            @foreach(['A+','A-','B+','B-','O+','O-','AB+','AB-'] as $t)
                <option {{ $blood->type == $t ? 'selected' : '' }}>{{ $t }}</option>
            @endforeach
        </select>
        <input type="number" name="bags" value="{{ $blood->bags }}" class="border p-2 w-full mb-2" required>
        <select name="status" class="border p-2 w-full mb-2" required>
            <option value="available" {{ $blood->status=='available' ? 'selected' : '' }}>Available</option>
            <option value="used" {{ $blood->status=='used' ? 'selected' : '' }}>Used</option>
            <option value="expired" {{ $blood->status=='expired' ? 'selected' : '' }}>Expired</option>
        </select>
        <input type="date" name="donated_at" value="{{ $blood->donated_at }}" class="border p-2 w-full mb-2" required>
        <button type="submit" class="bg-blue-500 text-white px-4 py-2">Update</button>
    </form>
</div>
@endsection