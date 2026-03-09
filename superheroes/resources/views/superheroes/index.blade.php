<h1>Superheroes</h1>

<a href="{{ route('superheroes.create') }}">Add Superhero</a>

@foreach($superheroes as $hero)
<div>
    <h3>{{ $hero->hero_name }}</h3>
    <img src="{{ $hero->photo_url }}" width="120">
    
    <a href="{{ route('superheroes.show', $hero->id) }}">View</a>
    <a href="{{ route('superheroes.edit', $hero->id) }}">Edit</a>

    <form action="{{ route('superheroes.destroy', $hero->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit">Delete</button>
    </form>
</div>
@endforeach