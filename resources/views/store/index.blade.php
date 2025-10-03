@extends('store/layouts.app')
@section('title', 'Store - Home')
@section('content')

  <!-- carousel Start -->
  @include('store.components.carousel')
  <!-- carousel End -->


  <!-- Categories Start -->
  @include('store.components.categories')
  <!-- Categories End -->


  <!-- Products Start -->
  @include('store.components.products')
  <!-- Products End -->

  <!-- Brand Start -->
  @include('store.components.brand')
  <!-- Brand End -->
@endsection