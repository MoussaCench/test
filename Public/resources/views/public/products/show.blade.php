@extends('public.layouts.app')

@section('title', 'Détail du produit - Senrecolte')

@section('content')
    @livewire(\App\Http\Livewire\Public\ProductDetail::class, ['slug' => $slug], key('product-detail-' . $slug))
@endsection

