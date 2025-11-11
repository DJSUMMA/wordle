@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow">
    <h2 class="text-2xl font-bold text-center mb-4">Speel Wordle</h2>

    @if ($errors->any())
        <div class="alert alert-danger mb-3">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('guess') }}" method="POST" class="mb-4">
        @csrf
        <div class="input-group mb-3">
            <input type="text" name="guess" maxlength="5" class="form-control text-uppercase" placeholder="Raad het woord" required>
            <button class="btn btn-primary">Gok</button>
        </div>
    </form>

    @php
        $guesses = session('wordle_guesses', []);
    @endphp

    @if (count($guesses) > 0)
        <div class="space-y-2">
            @foreach ($guesses as $g)
                <div class="flex justify-center gap-1">
                    @foreach ($g as $letter)
                        @php
                            $color = match($letter['status']) {
                                'correct' => 'bg-green-500 text-white',
                                'present' => 'bg-yellow-400 text-white',
                                default => 'bg-gray-400 text-white'
                            };
                        @endphp
                        <div class="w-10 h-10 flex items-center justify-center text-xl font-bold {{ $color }} rounded">
                            {{ strtoupper($letter['letter']) }}
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
