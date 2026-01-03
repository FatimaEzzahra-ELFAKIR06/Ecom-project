<div>
    <!-- An unexamined life is not worth living. - Socrates -->

    <form action="{{route('uppro')}}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="id" value="{{$prod->id}}">
        <label for="name"> The name of the product : </label>
        <input type="text" name="name" value="{{$prod->name}}"><br><br><br>
        <label for="nal"> The description of the product : </label>
        <textarea name="description">{{$prod->description}}</textarea><br><br>br
        <label for="nk"> The price of the product : </label>
        <input type="text" name="price" value="{{$prod->price}}"><br><br><br>
        <label for="n"> The production date of the product : </label>
        <input type="date" name="productiondate" value="{{$prod->productiondate}}"><br><br><br>
        <label for="nam"> The type of the product : </label>
        @if ($prod->type='w')
        <input type="radio" name="type" value="w" checked >w
        <input type="radio" name="type" value="u">u
        @else 
        <input type="radio" name="type" value="w">w
        <input type="radio" name="type" value="u" checked>u
        @endif
        <br><br><br>
        <label for="na"> The picture of the product : </label>
        <input type="file" name="picture" value="{{$prod->picture}}"><br><br><br>
        <label for="no"> The category of the product : </label>
        <select name="cat_id">
        @foreach($cats as $cat)
            <option value="{{ $cat->id }}" 
            @if($prod->cat_id == $cat->id) selected @endif>{{ $cat->name }}</option>
        @endforeach
        </select>
        <input type="submit" value="Update" >
        <input type="reset">
    </form>

</div>