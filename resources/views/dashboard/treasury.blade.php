@extends('layouts.dashboard')

@section('content')

<h2 class="text-2xl font-bold mb-6">Treasury</h2>

<div class="grid grid-cols-3 gap-6">
    <div class="bg-white p-6 rounded shadow">
        <p>Total Funds</p>
        <h3 class="text-xl font-bold">$500,000</h3>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <p>Investments</p>
        <h3 class="text-xl font-bold">$250,000</h3>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <p>Savings</p>
        <h3 class="text-xl font-bold">$300,000</h3>
    </div>
</div>

@endsection