@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h2 class="text-xl font-bold mb-4">Add Donation</h2>
    <form method="POST" action="{{ route('blood.store') }}">
        @csrf
        <input type="text" name="donor" placeholder="Donor Name" class="border p-2 w-full mb-2" required>
        <select name="type" class="border p-2 w-full mb-2" required>
            <option>A+</option><option>A-</option><option>B+</option><option>B-</option>
            <option>O+</option><option>O-</option><option>AB+</option><option>AB-</option>
        </select>
        <input type="number" name="bags" placeholder="Number of bags" class="border p-2 w-full mb-2" required>
        <select name="status" class="border p-2 w-full mb-2" required>
            <option value="available">Available</option>
            <option value="used">Used</option>
            <option value="expired">Expired</option>
        </select>
        <input type="date" name="donated_at" class="border p-2 w-full mb-2" required>
        <button type="submit" class="bg-blue-500 text-white px-4 py-2">Save</button>
    </form>
</div>
@endsection