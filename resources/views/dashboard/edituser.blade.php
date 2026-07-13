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


@php $user = auth()->user(); @endphp
<h2 class="text-2xl font-bold mb-6">Profile Settings</h2>

<div class="grid md:grid-cols-3 gap-6">

    <!-- LEFT: PROFILE CARD -->
    <div class="bg-white p-6 rounded-xl shadow text-center">

        <!-- Profile Image -->
        <div class="relative w-24 h-24 mx-auto mb-4">
            <img src="{{ asset('storage/' . auth()->user()->avatar) }}"
     class="w-20 h-20 rounded-full mb-4">

            <!-- KYC Badge -->
            @if(auth()->user()->kyc_verified)
                <span class="absolute bottom-0 right-0 bg-green-500 text-white text-xs px-2 py-1 rounded-full">
                    ✔
                </span>
            @endif
        </div>

        <h3 class="font-semibold">{{ auth()->user()->name }}</h3>
        <p class="text-sm text-gray-500">{{ auth()->user()->email }}</p>

        <!-- Wallet Address -->
        <div class="mt-4 bg-gray-100 p-2 rounded text-sm flex justify-between items-center">
            <span class="truncate">
                {{ auth()->user()->wallet_address ?? 'No wallet yet' }}
            </span>

            @if($user->wallet_address)
                <button onclick="navigator.clipboard.writeText('{{ $user->wallet_address }}')"
                    class="text-blue-600 text-xs ml-2">
                    Copy
                </button>
            @endif
        </div>

    </div>

    <!-- RIGHT: SETTINGS -->
    <div class="md:col-span-2 space-y-6">

 <!-- BASIC INFO -->
<form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="bg-white p-6 rounded-xl shadow">
    @csrf

    <label class="block mb-2 font-semibold">Name</label>
    <input type="text" name="name" value="{{ auth()->user()->name }}" class="w-full mb-4 p-2 border rounded">

    <label class="block mb-2 font-semibold">Email</label>
    <input type="email" name="email" value="{{ auth()->user()->email }}" class="w-full mb-4 p-2 border rounded" readonly>

    <label class="block mb-2 font-semibold">Profile Avatar</label>
    <input type="file" name="avatar" class="w-full mb-4 p-2 border rounded">

    @if(auth()->user()->avatar)
        <p class="mb-4">Current Avatar:</p>
        <img src="{{ asset('storage/' . auth()->user()->avatar) }}"
     class="w-20 h-20 rounded-full mb-4">
    @endif

    <button class="bg-blue-600 text-white px-4 py-2 rounded">
        Update Profile
    </button>
</form>

        <!-- PASSWORD -->
        <form method="POST" action="/profile/password"
              class="bg-white p-6 rounded-xl shadow">
            @csrf

            <h3 class="font-semibold mb-4">Change Password</h3>

            <input type="password" name="password"
                class="w-full mb-4 p-2 border rounded"
                placeholder="New Password">

            <input type="password" name="password_confirmation"
                class="w-full mb-4 p-2 border rounded"
                placeholder="Confirm Password">

            <button class="bg-blue-600 text-white px-4 py-2 rounded">
                Update Password
            </button>
        </form>

        <!-- WALLET -->
         <form method="POST" action="{{ route('profile.wallet') }}" class="bg-white p-6 rounded-xl shadow">
        <!-- <form method="POST" action="/profile/wallet"> -->
            @csrf

            <h3 class="font-semibold mb-4">Wallet Address</h3>

            <input type="text" name="wallet_address"
                value="{{ auth()->user()->wallet_address }}"
                class="w-full mb-4 p-2 border rounded"
                placeholder="Enter wallet address">

            <button class="bg-blue-600 text-white px-4 py-2 rounded">
                Save Wallet
            </button>
        </form>

       <!-- TWO FACTOR -->
<div class="bg-white p-6 rounded-xl shadow">
    <h3 class="font-semibold mb-4">Two-Factor Authentication</h3>

    @if(!$user->two_factor_enabled)

        <form method="GET" action="{{ route('2fa.generate') }}">
            
      
                <button class="bg-blue-600 text-white px-4 py-2 rounded" type="submit">
                    Enable 2FA
                </button>
          
        </form>

    @else

        <div class="flex justify-between items-center">
            <p class="text-green-600 text-sm font-semibold">
                2FA is enabled
            </p>

            <form method="POST" action="{{ route('2fa.disable') }}">
                @csrf
                <button class="bg-red-500 text-white px-4 py-2 rounded">
                    Disable
                </button>
            </form>
        </div>

    @endif
</div>

    </div>

</div>

@endsection