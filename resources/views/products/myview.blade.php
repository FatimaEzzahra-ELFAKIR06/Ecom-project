<h2 style="text-align:center;">Order Invoice</h2>

<p><strong>Order ID:</strong> {{ $order->id }}</p>
<p><strong>Date:</strong> {{ $order->date }}</p>
<p><strong>User ID:</strong> {{ $order->id_user }}</p>

<table border="1" width="100%" cellpadding="8" cellspacing="0">
    <tr>
        <th>Product</th>
        <th>Qte</th>
        <th>Price</th>
        <th>Total</th>
    </tr>

    @php $sum = 0; @endphp

    @foreach ($cart as $line)
        @php
            $prod = \App\Models\Product::find($line->id_product);
            $total = $prod->price * $line->qte;
            $sum += $total;
        @endphp

        <tr>
            <td>{{ $prod->name }}</td>
            <td>{{ $line->qte }}</td>
            <td>{{ $prod->price }} DH</td>
            <td>{{ $total }} DH</td>
        </tr>
    @endforeach

    <tr>
        <th colspan="3" style="text-align:right;">Total</th>
        <th>{{ $sum }} DH</th>
    </tr>
</table>

<p style="text-align:center; margin-top:20px;">
    Thank you for your purchase ❤️
</p>
