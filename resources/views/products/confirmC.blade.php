<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f6f7fb;
        padding: 20px;
    }

    .container {
        max-width: 800px;
        margin: auto;
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }

    h2, h3 {
        color: #333;
        margin-bottom: 20px;
        text-align: center;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
    }

    table th {
        background: #4A90E2;
        color: white;
        padding: 12px;
        font-weight: bold;
        text-align: left;
    }

    table td {
        background: #f9f9f9;
        padding: 12px;
        border-bottom: 1px solid #ddd;
    }

    table tr:hover td {
        background: #eef5ff;
    }

    button {
        background: #4A90E2;
        color: white;
        padding: 12px 18px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        margin-top: 15px;
        font-size: 15px;
        transition: 0.25s;
    }

    button:hover {
        background: #357ABD;
    }

    input, textarea, select {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        margin-bottom: 15px;
    }

    .back-btn {
        background: #aaa;
    }

    .back-btn:hover {
        background: #888;
    }
</style>

<div class="container">
    <h2>✔️ Confirm Your Order</h2>

    <h3>Order Summary</h3>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Qte</th>
            <th>Price</th>
            <th>Total</th>
        </tr>

        @php $sum = 0; @endphp

        @foreach ($cart as $item)
            @php
                $lineTotal = $item['qte'] * $item['price'];
                $sum += $lineTotal;
            @endphp
            <tr>
                <td>{{ $item['id'] }}</td>
                <td>{{ $item['name'] }}</td>
                <td>{{ $item['qte'] }}</td>
                <td>{{ $item['price'] }} DH</td>
                <td>{{ $lineTotal }} DH</td>
            </tr>
        @endforeach

        <tr>
            <th colspan="4">Total Amount</th>
            <th>{{ $sum }} DH</th>
        </tr>
    </table>

    <h3>Card Payment</h3>

    <form action="{{ route('order.store') }}" method="POST">
        @csrf

        <label>Card Number</label>
        <input type="text" name="card_number" maxlength="16" required>

        <label>Expiration Date</label>
        <input type="month" name="card_exp" required>

        <label>CVV</label>
        <input type="password" name="card_cvv" maxlength="3" required>

        <button type="submit">Confirm Payment & Order</button>
    </form>

    <a href="{{ route('product') }}">
        <button class="back-btn">Cancel</button>
    </a>
</div>
