@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-10 p-6 bg-white rounded shadow">
    <h2 class="text-xl font-bold mb-4">Two-Factor Authentication</h2>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('2fa.verify') }}">
        @csrf
        <label for="code" class="block mb-2">Enter 6-digit code</label>
        <input type="text" name="code" id="code" class="w-full mb-4 p-2 border rounded" required autofocus>
        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded">
            Verify
        </button>
    </form>
</div>
@endsection