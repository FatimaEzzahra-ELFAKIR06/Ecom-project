<div>
    <!-- Be present above all else. - Naval Ravikant -->
    <form action="{{route('productadd')}}" method="POST" enctype="multipart/form-data">
        @csrf
        <label for="name"> The name of the product : </label>
        <input type="text" name="name"><br><br><br>
        <label for="nal"> The description of the product : </label>
        <textarea name="description"></textarea><br><br><br>
        <label for="nk"> The price of the product : </label>
        <input type="text" name="price"><br><br><br>
        <label for="n"> The productiondate of the product : </label>
        <input type="date" name="productiondate"><br><br><br>
        <label for="nam"> The type of the product : </label>
        <input type="radio" name="type" value="w" checked>
        <input type="radio" name="type" value="u"><br><br><br>
        <label for="na"> The picture of the product : </label>
        <input type="file" name="picture"><br><br><br>
        <label for="cat"> The category : </label>
        <select name="categ">
            <option value="0">Choose here : </option>
            @foreach($cats as $cat)
            <option value="{{$cat->id}}">{{$cat->name}}</option>
            @endforeach
        </select><br><br><br>
        <input type="submit" >
        <input type="reset">
    </form>


</div>
