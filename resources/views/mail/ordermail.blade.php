{{-- <x-mail::message>
# Introduction

The body of your message.

<x-mail::button :url="''">
Button Text
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message> --}}

@component('mail::message')
# Order Confirmation 🎉

Your order has been confirmed!

**Order ID:** {{ $order->id }}  
**Order Date:** {{ $order->date }}

Your invoice is attached as a PDF file.

Thanks for shopping with us ❤️

@endcomponent

