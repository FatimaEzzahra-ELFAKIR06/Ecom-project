<div>
    <!-- Simplicity is the essence of happiness. - Cedric Bledsoe -->

    <form action="{{route('searchpro')}}" >
        @csrf
    <label for="k">     Search for a product here : </label>
    <input type="text" name="criteria">
    {{-- <input type="button" value="Search"> --}}
    <button><img src="{{asset('icons/search.jpg')}}" alt="search" width="140" height="19"></button>
    <button><a href="{{route('product')}}" ><img src="{{asset('icons/back.png')}}" alt="back" width="60" height="19"></a></button>
    </form>
</div>
