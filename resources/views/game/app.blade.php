@extends('layouts.app')
@section('content')
<div class="bg-white p-6 rounded shadow max-w-2xl mx-auto">
  <h2 class="text-2xl font-bold mb-4">Speel Wordle</h2>

  <form method="POST" action="{{ auth()->check() ? route('games.guess', $game ?? 0) : route('guess') }}">
    @csrf
    <div class="d-flex mb-3">
      <input name="guess" maxlength="5" required placeholder="Raad het woord" class="form-control text-uppercase me-2">
      <button class="btn btn-success">Gok</button>
    </div>
  </form>

  @if(auth()->check())
    <h4 class="text-lg font-semibold mb-2">Je gokken (opgeslagen)</h4>
    @foreach($game->guesses ?? [] as $guess)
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
  @else
    <h4 class="text-lg font-semibold mb-2">Je gokken (niet opgeslagen)</h4>
    @foreach(session('wordle_guesses', []) as $guess)
      <div class="d-flex gap-2 mb-2">
        @foreach($guess as $cell)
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
  @endif
</div>
@endsection
