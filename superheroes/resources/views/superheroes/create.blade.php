<h1>Add Superhero</h1>

<form action="{{ route('superheroes.store') }}" method="POST">
@csrf

<input type="text" name="real_name" placeholder="Real Name">

<input type="text" name="hero_name" placeholder="Hero Name">

<input type="text" name="photo_url" placeholder="Photo URL">

<textarea name="description" placeholder="Description"></textarea>

<button type="submit">Save</button>

</form>