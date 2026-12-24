@extends('layouts.admin')

@section('title', 'Ubah Pengguna')
@section('heading', 'Ubah Pengguna')

@section('content')
    @include('admin.users._form', ['user' => $user])
@endsection
