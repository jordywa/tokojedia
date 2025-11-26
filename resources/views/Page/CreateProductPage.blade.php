@extends('Component.ProductForm')

@section('doc_title', 'Create Product')

@section('action_field')
    action="{{route('logicProduct.create', ['shopid' => $shop->ShopID, 'userid' => $userid])}}"
@endsection

@section('btnSubmit', 'Create')

@section('btnStyle', 'btn-success')
