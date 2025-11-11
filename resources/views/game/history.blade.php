@extends('layouts.app')
@section('content')
<div class="bg-white p-6 rounded shadow max-w-3xl mx-auto">
  <h2 class="text-2xl font-bold mb-4">Jouw geschiedenis</h2>

  @foreach($games as $game)
    <div class="border p-3 mb-3 rounded">
      <div class="flex justify-between">
        <span>Game #{{ $game->id }} — {{ $game->won ? 'Gewonnen 🎉' : 'Niet gewonnen' }}</span>
        <span>{{ $game->attempts }} pogingen</span>
      </div>

      <div class="mt-2">
        @foreach($game->guesses as $guess)
          <div class="d-flex gap-2 mb-2">
            @foreach($guess->result as $cell)
              @php
                $cls = match($cell['status']) {
                  'correct' => 'bg-success text-white',
                  'present' => 'bg-warning text-dark',
                  default => 'bg-light text-dark'
                };
              @endphp
              <div class="letter-box {{ $cls }}">{{ strtoupper($cell['letter']) }}</div>
            @endforeach
          </div>
        @endforeach
      </div>
    </div>
  @endforeach
</div>
@endsection
