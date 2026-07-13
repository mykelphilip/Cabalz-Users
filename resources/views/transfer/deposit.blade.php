@extends('layouts.dashboard')  

@section('content')
<!-- Error Message Handler -->
@if(session('success'))
    <div class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition">
    {{ session('success') }}
</div>
@endif
@if ($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        <ul>
            @foreach ($errors->all() as $error)
                <li>• {{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="max-w-4xl mx-auto">

    <!-- HEADER -->
    <div class="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 text-white p-6 rounded-2xl shadow-xl mb-6">
        <h2 class="text-2xl font-bold">Fund Your Wallet</h2>
        <p class="text-blue-100 text-sm mt-1">
            Fast, secure, and flexible payment options
        </p>
    </div>

    <!-- BALANCE CARD (IMPROVED) -->
    <div class="bg-white rounded-2xl shadow-md p-6 mb-6 flex justify-between items-center border border-gray-100">
        <div>
            <p class="text-gray-400 text-sm">Available Balance</p>
            <h3 class="text-3xl font-bold text-gray-800 mt-1">
                ${{ number_format(auth()->user()->balance, 2) }}
            </h3>
        </div>

        <div class="flex items-center space-x-2 bg-green-100 text-green-600 px-4 py-2 rounded-full text-sm font-semibold">
            <span>●</span>
            <span>Active</span>
        </div>
    </div>

    <!-- FORM -->
    <div class="bg-white rounded-2xl shadow-xl p-8">

        <h3 class="text-lg font-bold mb-6">Enter Amount</h3>

        <form method="POST" action="{{ route('deposit.process') }}">
            @csrf

            <!-- AMOUNT -->
            <div class="mb-6">
                <label class="block text-sm text-gray-600 mb-2">Amount ($)</label>

                <div class="relative">
                    <span class="absolute left-4 top-3 text-gray-400">$</span>
                    <input 
                        type="number" 
                        name="amount" 
                        required
                        min="250000"
                        class="w-full pl-10 pr-4 py-3 border rounded-xl focus:ring-2 focus:ring-blue-500 text-lg shadow-sm"
                        placeholder="Minimum deposit: 250,000"
                    >
                </div>
            </div>

            <!-- QUICK SELECT -->
            <div class="grid grid-cols-4 gap-3 mb-8">
                @foreach([250000, 500000, 900000, 2500000] as $quick)
                    <button 
                        type="button"
                        onclick="setAmount({{ $quick }})"
                        class="border rounded-xl py-2 hover:bg-blue-50 hover:border-blue-500 transition text-sm font-semibold"
                    >
                        ${{ number_format($quick) }}
                    </button>
                @endforeach
            </div>

            <!-- PAYMENT METHOD -->
            <div class="mb-8">
                <label class="block text-sm text-gray-600 mb-3">Choose Payment Method</label>

                <div class="grid grid-cols-2 gap-4">

                    <!-- CARD OPTION -->
                    <label class="payment-option border rounded-xl p-4 cursor-pointer hover:border-blue-500">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <input type="radio" name="method" value="card" checked onchange="toggleGateway('card')">
                                <span class="font-semibold text-gray-700">💳 Card Payment</span>
                            </div>
                        </div>

                        <!-- CARD GATEWAYS -->
                        <div id="cardGateways" class="mt-4">
                            <select name="card_gateway" class="w-full border rounded-lg p-2 text-sm">
                                <option value="paystack">Paystack</option>
                                <option value="stripe">Stripe</option>
                            </select>
                            <p class="text-xs text-gray-400 mt-1">Secure card payments via trusted providers</p>
                        </div>
                    </label>

                    <!-- CRYPTO OPTION -->
                    <label class="payment-option border rounded-xl p-4 cursor-pointer hover:border-purple-500">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <input type="radio" name="method" value="crypto" onchange="toggleGateway('crypto')">
                                <span class="font-semibold text-gray-700">🪙 Crypto Payment</span>
                            </div>
                        </div>

                        <!-- CRYPTO GATEWAYS -->
                        <div id="cryptoGateways" class="mt-4 hidden">
                            <select name="crypto_gateway" class="w-full border rounded-lg p-2 text-sm">
                                <option value="binance">Binance Pay</option>
                                <option value="bybit">Bybit Pay</option>
                                <option value="moonpay">MoonPay</option>
                            </select>
                            <p class="text-xs text-gray-400 mt-1">Pay with BTC, USDT, ETH and more</p>
                        </div>
                    </label>

                </div>
            </div>
<!-- CONVERSION RATE DISPLAY  -->
<p id="conversionPreview" class="text-sm text-gray-500 mt-2"></p>

            <!-- SUBMIT -->
            <button 
                type="submit"
                class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-3 rounded-xl font-semibold hover:opacity-90 transition shadow-md"
            >
                Continue Deposit →
            </button>

        </form>

    </div>

    <!-- TRUST NOTE -->
    <div class="mt-6 text-center text-sm text-gray-500">
        🔒 Protected with PCI-DSS compliant encryption
    </div>

</div>

<!-- SCRIPT -->
<script>
function setAmount(amount) {
    document.querySelector('input[name="amount"]').value = amount;
}

function toggleGateway(type) {
    const card = document.getElementById('cardGateways');
    const crypto = document.getElementById('cryptoGateways');

    if(type === 'card') {
        card.classList.remove('hidden');
        crypto.classList.add('hidden');
    } else {
        crypto.classList.remove('hidden');
        card.classList.add('hidden');
    }
}

async function previewConversion(amount) {
    const res = await fetch(`/fx/preview?amount=${amount}`);
    const data = await res.json();

    document.getElementById('conversionPreview').innerText =
        `$${amount} ≈ ₦${data.ngn}`;
}
</script>

@endsection