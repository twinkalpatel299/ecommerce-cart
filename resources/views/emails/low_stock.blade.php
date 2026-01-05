

@component('mail::message')
# Low Stock Alert

**{{ $product->name }}** is running low on stock!

- Current Stock: {{ $product->stock_quantity }}
- Price: ${{ $product->price }}

Please restock soon!
@endcomponent

