@extends('layouts.admin')

@section('title', 'Ubah Inovasi')
@section('heading', 'Ubah Inovasi & HKI')

@section('content')
    @include('admin.innovations._form', ['innovation' => $innovation])
@endsection
