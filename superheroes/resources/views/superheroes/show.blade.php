<h1>{{ $superhero->hero_name }}</h1>

<img src="{{ $superhero->photo_url }}" width="200">

<p>Real Name: {{ $superhero->real_name }}</p>

<p>{{ $superhero->description }}</p>

<a href="{{ route('superheroes.index') }}">Back</a>