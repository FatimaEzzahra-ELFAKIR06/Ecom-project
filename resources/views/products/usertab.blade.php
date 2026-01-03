<div>
    <!-- Live as if you were to die tomorrow. Learn as if you were to live forever. - Mahatma Gandhi -->

    @include('products.search')
<style>
    table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
        font-family: Arial, sans-serif;
        font-size: 14px;
    }

    th {
        background-color: #FDE4CF;
        border: 1px solid #ccc;
        padding: 10px;
        font-weight: bold;
    }

    td {
        border: 1px solid #ccc;
        padding: 10px;
    }

    tr:nth-child(even) {
        background-color: #FBF8CC;
    }

    tr:hover {
        background-color: #FDE4CF;
    }

    a {
        color: #5a5a5a;
        text-decoration: none;
        font-weight: bold;
    }

    a:hover {
        text-decoration: underline;
        color: #000;
    }
</style>

<div>
    @if (isset($msg))
        <p>{{ $msg }}</p>
    @endif
    <p style="margin-left: 1200px"> <a href="{{Route('Showchart')}}"><img src="{{asset('icons/panier.png')}}" alt="logout" width="40" height="35" alt="sorry"></a> </p>
    <h2>Hello, Miss {{ $email }}, You're {{ $privilage }}</h2>

    <table border="2" cellpadding="8" style="border-collapse: collapse; margin-left: 40px;">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Production Date</th>
            <th>Type</th>
            <th>Picture</th>
            <th>Category id</th>
            <th>Category name</th>
            <th>Created At</th>
            <th>Updated At</th>
            {{-- <th colspan="3">
                <a href="{{route('prform')}}">
                    <img src="{{asset('icons/add.png')}}" alt="add" width="40" height="20">
                </a>
            </th> --}}
        </tr>

        @foreach ($prods as $prod)
            <tr>
                <td>{{ $prod->id }}</td>
                <td>{{ $prod->name }}</td>
                <td>{{ $prod->description }}</td>
                <td>{{ $prod->production_date }}</td>
                <td>{{ $prod->type }}</td>
                <td><img src="{{asset('pictures/'.$prod->picture)}}" alt="sorry" width="120" height="90"></td>
                <td>{{ $prod->cat_id }}</td>
                <td>{{$prod->category->name}}</td>
                <td>{{ $prod->created_at }}</td>
                <td>{{ $prod->updated_at }}</td>
                <td><form action="{{ route('addtocart') }}" method="POST">
    @csrf
    <input type="hidden" name="id" value="{{ $prod->id }}">
    <input type="number" name="qte" min="1" max="12" value="0" required>
    <button type="submit">Add to cart</button>
</form></td>

                <td><a href="{{Route('proshow',['id'=>$prod->id])}}"><img src="{{asset('icons/show.png')}}" alt="show" width="40" height="35"></a></td>
                {{-- <td><a href="{{Route('prodel',['id'=>$prod->id])}}"><img src="{{asset('icons/drop.jpeg')}}" alt="delete" width="40" height="35"></a></td>
                <td><a href="{{Route('proedit',['id'=>$prod->id])}}"><img src="{{asset('icons/update.png')}}" alt="edit" width="40" height="35"></a></td> --}}
            </tr>
        @endforeach

    </table>

    <button>
        <a href="{{Route('LogOut')}}">
            <img src="{{asset('icons/logout.png')}}" alt="logout" width="40" height="35">
        </a>
    </button>
</div>
</div>
