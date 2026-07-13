@extends('layouts.dashboard')

@section('content')

<!-- Success Message -->
@if(session('success'))
    <div class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg mb-4 transition">
        {{ session('success') }}
    </div>
@endif

<!-- Error Messages -->
@if ($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="bg-white p-4 rounded-xl shadow max-w-lg mx-auto">
    <h2 class="text-3xl font-bold mb-4">Setup Two-Factor Authentication</h2>

    <p class="mb-4 text-sm text-gray-600">
        Scan the QR code below with Google Authenticator or any TOTP app
    </p>

    <div class="mb-6 flex justify-center">
        {!! $qrCode !!}
    </div>

    <form method="POST" action="{{ route('2fa.enable') }}">
        @csrf

        <label for="code" class="block mb-2 font-medium text-gray-700">Enter 6-digit code</label>
        <input type="text" id="code" name="code" 
               placeholder="123456"
               class="w-full mb-4 p-2 border rounded focus:ring focus:ring-green-200"
               required autofocus>

        <button type="submit" 
                class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded transition">
            Confirm & Enable 2FA
        </button>
    </form>

    <form method="POST" action="{{ route('2fa.disable') }}" class="mt-4">
        @csrf
        <button type="submit" 
                class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded transition">
            Disable 2FA
        </button>
    </form>
</div>

@endsection