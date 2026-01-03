<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Categories;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
//     public function index(Request $request)
// {
//     $prods = Product::all();

//     $email = $request->session()->get('email');
//     $privilage = $request->session()->get('privilage');

//     return view('products.index')->with([
//         'prods' => $prods,
//         'email' => $email,
//         'privilage' => $privilage
//     ]);
// }
public function index(Request $request)
{
    $email = $request->session()->get('email');

    if (!isset($email)) {
        return redirect()->route('login');
    }

    $prods = Product::all(); 

    if ($request->session()->get('privilage') == 'ad') {
        return view('products.index')
            ->with(['prods' => $prods])->with(['email' => $email,'privilage' => $request->session()->get('privilage')
            ]);
    } else {
        return view('products.usertab')->with(['prods' => $prods])->with(['email' => $email,'privilage' => $request->session()->get('privilage')
            ]);
    }
}
    public function apiProducts(){
    $products = Product::with('category')->get();

    return response()->json([
        'products' => $products
    ]);}




    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cats=Categories::all();
        return view('products.form')->with(['cats'=>$cats]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $prod=new Product;
        $prod->name=$request->input('name');
        $prod->description=$request->input('description');
        $prod->price=$request->input('price');
        $prod->productiondate=$request->input('productiondate');
        $prod->type=$request->input('type');
        $request->validate(['picture' => 'required|image|mimes:png,jpg,jpeg,gif|max:2048']);
        $pictureName=uniqid(). '.'.$request->picture->extension();
        $request->picture->move(public_path('pictures'),$pictureName);
        $prod->picture=$pictureName;
        $prod->cat_id=$request->input('categ');
        $prod->save();
        return redirect()->Route('product');

    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $prod=Product::find($id);
        return view('products.show')->with(['prod'=>$prod]);
    }
    public function del($id){
        $prod=Product::find($id);
        $prod->delete();
        return redirect()->route('product');
    }

    /**
     * Show the form for editing the specified resource.
     */


    public function edit(string $id)
    {
        $prod=Product::find($id);
        $cats=Categories::all();
        return view('products.eform')->with(['prod'=>$prod,'cats'=>$cats]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $id=$request->input('id');
        $prod=Product::find($id);

        $prod->name=$request->input('name');
        $prod->description=$request->input('description');
        $prod->price=$request->input('price');
        $prod->productiondate=$request->input('productiondate');
        $prod->type=$request->input('type');
        $prod->picture='';
        $prod->cat_id=$request->input('cat_id');
        $prod->save();
        return redirect()->Route('product');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
public function search(Request $request)
{
    $criteria = $request->input('criteria');
    $prods = Product::where('name', 'like', $criteria . '%')->get();

    $email = $request->session()->get('email');
    $privilage = $request->session()->get('privilage');

    if ($privilage == 'ad') {
        return view('products.index')->with([
            'prods' => $prods,
            'email' => $email,
            'privilage' => $privilage
        ]);
    } else {
        return view('products.usertab')->with([
            'prods' => $prods,
            'email' => $email,
            'privilage' => $privilage
        ]);
    }
}

}
