<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\Quantity;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\ordermail;
use Illuminate\Support\Facades\Mail;




class ChartController extends Controller
{
    // public function MAil(order id ?){
    //     $maildata=['title'=>'Order confirmation','body'=>'The order has been ordered succefully'];
    //     Mail::to('@')->send(new ordermail($maildata));
    // }

    public function sendEmail($id)
{
    $order = Order::find($id);
    $cart  = Quantity::where('id_order', $id)->get();

    $pdf = Pdf::loadView('products.myview', [
        'order' => $order,
        'cart' => $cart
    ])->output();

    $email = User::find($order->id_user)->email;

    Mail::to($email)->send(new ordermail($order, $pdf));
    return redirect()->route('product');

    // return back();
}


    public function downloadOrderPDF($id)
{
    $order = Order::find($id);
    $cart = Quantity::where('id_order', $id)->get();

    $pdf = Pdf::loadView('products.myview', [
        'order' => $order,
        'cart'  => $cart
    ]);

    return $pdf->download('Order-'.$order->id.'.pdf');
}


    // public function addtocart(Request $request){
    //     put('cart',array())->with(['cart'=>$Cart] );
    //     $cart=$request->session()->get('cart');
    //     array_push($request->get('cart'),array(id,qte));
    //     //redirect?
    // }
//     public function addtocart(Request $request)
// {
    
//     $id = $request->input('id');
//     $qte = $request->input('qte');

//     $cart = $request->session()->get('cart',array());
//     array_push($cart, array($id, $qte));
//     $request->session()->put('cart', $cart);
//     return redirect('/prods');
// }



public function addtocart(Request $request)
{
    $id = $request->input('id');
    $qte = $request->input('qte');

    $prod = Product::find($id);

    $cart = $request->session()->get('cart', []);

    $found = false;

    foreach ($cart as $key => $item) {
        if ($item['id'] == $id) {
            $cart[$key]['qte'] += $qte;
            $found = true;
            break;
        }
    }
    if (!$found) {
        $cart[] = [
            'id'   => $prod->id,
            'name' => $prod->name,
            'price'=> $prod->price,
            'qte'  => $qte
        ];
    }

    // 5. Save cart
    $request->session()->put('cart', $cart);

    return redirect('/prods');}

    public function Showchart(Request $request){
    $cart = $request->session()->get('cart',[]); 
    return view('products.showcart',['cart'=>$cart]);}

    public function confirmOrder(Request $request){
    $cart = $request->session()->get('cart', []);
    return view('products.confirmC', ['cart' => $cart]);}

   public function storeOrder(Request $request){
    $order = new Order();
    $order->date = date('Y-m-d');
    $order->id_user = User::where('email', $request->session()->get('email'))->first()->id;
    $order->save();

    $cart = $request->session()->get('cart', []);
    foreach ($cart as $item) {
        $line = new Quantity();
        $line->id_order = $order->id;
        $line->id_product = $item['id'];
        $line->qte = $item['qte'];
        $line->save();
    }
    $request->session()->put('cart', []);

return view('products.orders', [
    'order' => $order,
    'cart'  => $cart
]);
}
public function removeFromCart(Request $request, $id)
{
    $cart = $request->session()->get('cart', []);

    foreach ($cart as $key => $item) {
        if ($item['id'] == $id) {
            unset($cart[$key]);
            // break;
        }
    }

    // // Re-index array
    // $cart = array_values($cart);

    // Save updated cart
    $request->session()->put('cart', $cart);

    // Stay on the same page (cart)
    return redirect()->route('Showchart');
}


    //dd("Order stored! We will save in DB after.");
}
