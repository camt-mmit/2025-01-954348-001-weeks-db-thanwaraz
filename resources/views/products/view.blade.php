@extends('products.main', [
'title' => $product->name,
])

@section('content')
<dl>
    <dt>Code::</dt>
    <dd> {{ $product->code}} </dd>

    <dt>Name</dt>
    <dd> {{ $product->name}} </dd>

    <dt>Price</dt>
    <dd>
        <span style="display: inline-block; width: 10ch;" 
        class="app-cl-number">{{ $product->price }}</span>
    </dd>
</dl>

<pre>{{ $product->description }} </pre>
@endsection