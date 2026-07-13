@extends('layouts.lander')

@section('content')

<!-- BALANCE -->
<div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white p-8 rounded-xl mb-6 shadow-lg">
    <p class="text-sm uppercase tracking-wide text-blue-200">Available Balance</p>
    <h3 class="text-4xl font-bold mt-2">
        ${{ number_format(auth()->user()->balance, 2) }}
    </h3>

    <div class="mt-6 flex space-x-4">

        <a href="/deposit">
            <button class="bg-white text-blue-600 px-4 py-2 rounded-lg font-semibold hover:bg-gray-100" href="/deposit">
                Deposit
            </button>
        </a>

        <a href="/transfer">
              <button class="border border-white px-4 py-2 rounded-lg           hover:bg-white hover:text-blue-600">
            Transfer
            </button>
        </a>
    </div>
</div>

<!-- TRANSACTION HISTORY -->
@if(auth()->user()->hasDeposited())

<div class="bg-white rounded-xl shadow-lg p-6">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-bold">Transaction History</h3>

        <button class="text-blue-600 text-sm font-semibold hover:underline">
            View All
        </button>
    </div>

    <!-- FILTER -->
    <div class="mb-4 flex justify-between items-center">
        <input type="text" placeholder="Search transactions..."
            class="w-1/2 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">

        <select class="px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
            <option>All</option>
            <option>Credit</option>
            <option>Debit</option>
        </select>
    </div>

    <!-- TRANSACTION LIST -->
    <div class="divide-y">

   @foreach(auth()->user()->transactions()
    ->where('status', 'success')
    ->latest()
    ->take(5)
    ->get() as $tx)
        <div class="flex justify-between items-center py-4 hover:bg-gray-50 px-2 rounded-lg transition">
            
            <div class="flex items-center space-x-4">
                <div class="{{ $tx->type === 'credit' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }} p-2 rounded-full">
                    {{ $tx->type === 'credit' ? '↑' : '↓' }}
                </div>

                <div>
                    <p class="font-semibold">{{ $tx->description }}</p>
                    <span class="text-sm text-gray-500">
                        {{ $tx->created_at->format('M d, Y • h:i A') }}
                    </span>
                </div>
            </div>

            <span class="{{ $tx->type === 'credit' ? 'text-green-600' : 'text-red-500' }} font-semibold">
                {{ $tx->type === 'credit' ? '+' : '-' }}
                ${{ number_format($tx->amount, 2) }}
            </span>

        </div>
        @endforeach

    </div>

</div>

@else

<!-- EMPTY STATE (NEW USERS) -->
<div class="bg-white rounded-xl shadow-lg p-10 text-center">

    <div class="mb-4 text-5xl">💸</div>

    <h3 class="text-xl font-bold text-gray-700 mb-2">
        No Transactions Yet
    </h3>

    <p class="text-gray-500 mb-6">
        Your transaction history will appear here after your first deposit.
    </p>

    <a href="/deposit"
       class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
        Make Your First Deposit
    </a>

</div>

@endif
@endsection