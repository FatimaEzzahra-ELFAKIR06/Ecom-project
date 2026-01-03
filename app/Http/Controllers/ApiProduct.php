<?php

namespace App\Http\Controllers;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Categories;



class ApiProduct extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    return
    ['products'=>ProductResource::collection(Product::all())];
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    // $product = Product::create($request->all());
    // return response()->json($product, 200);
    $validated = $request->validate([
    'name' => 'required|string|max:255',
    'description' => 'nullable|string|max:100',
    'price' => 'nullable|integer|min:100|max:250',
    'productiondate'=>'nullable|date',
    'type'=>'required|string',
    'picture' =>'required|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:50120',
    'cat_id'=>'Integer']);

        print_r($validated);
       
        $file = $request->file('picture');
        $fileInfo = [
        'original_name' => $file->getClientOriginalName(),
        'extension' => $file->getClientOriginalExtension(),
        'mime_type' => $file->getMimeType(),
        'size' => $file->getSize(),
        'is_valid' => $file->isValid() ];
        $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        // $picture = $file->storeAs('pictures', $fileName);
        $validated['picture'] = $fileName ;
        $file->move(public_path('pictures'),$fileName);
    
    $product = Product::create($validated);
    return response()->json(['success' => true,'data' => $product], 201);
    
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
    $product = Product::find($id);
    return ['product'=> ProductResource::make($product)];
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
    $product=Product::find($id);
    $product->update($request->all());
    return response()->json($product, 200);
    }

    /**
     * Remove the specified resource from storage.
     */

//     public function apiProducts()
// {
//     $products = Product::with('category')->get();

//     return response()->json([
//         'products' => $products
//     ]);
// }

    public function destroy($id)
    {
    $product = Product::find($id);
    $product->delete();
    return response()->json(null);
    }
}
