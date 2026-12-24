@extends('layouts.admin')

@section('title', 'Ubah Fasilitas')
@section('heading', 'Ubah Fasilitas')

@section('content')
    @include('admin.facilities._form', ['facility' => $facility])
@endsection
