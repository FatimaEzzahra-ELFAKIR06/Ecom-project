<div>
    <!-- Do what you can, with what you have, where you are. - Theodore Roosevelt -->
    <fieldset>
        <label for="n"> The product id : </label><p>{{ $prod->id }}</p> <hr><br>
        <label for="n"> The product id : </label><p>{{ $prod->name }}</p> <hr><br>
        <label for="n"> The product id : </label><p>{{ $prod->description }}</p> <hr><br>
        <label for="n"> The product id : </label><p>{{ $prod->production_date }}</p> <hr><br>
        <label for="n"> The product id : </label><p>{{ $prod->type }}</p> <hr><br>
        <label for="n"> The product id : </label><p>{{ $prod->picture }}</p> <hr><br>
        <label for="n"> The product id : </label><p>{{ $prod->created_at }}</p> <hr><br>
        <label for="n"> The product id : </label><p>{{ $prod->updated_at }}</p> <hr><br>
        <button><a href="{{route('product')}}" >Back</a></button>
    </fieldset>
</div>
