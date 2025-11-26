@extends('Component.ProductForm')

@section('doc_title', 'Update Page')

@section('action_field')
    action="{{route('logicProduct.update', ['productid' => $product->ProductID, 'userid' => $userid])}}"
@endsection

@section('method_field')
    @method('PATCH')
@endsection

@section('value_name')
    value="{{$product->ProductName}}"
@endsection

@section('value_price')
    value="{{$product->ProductPrice}}"
@endsection

@section('value_name')
    value="{{$product->ProductName}}"
@endsection

@section('value_description'){{$product->ProductDescription}}@endsection

@section('value_stock')
    value="{{$product->ProductStock}}"
@endsection

@section('btnSubmit', 'Update')

@section('btnStyle', 'btn-primary')


