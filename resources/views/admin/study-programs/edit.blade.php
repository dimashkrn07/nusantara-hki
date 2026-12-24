@extends('layouts.admin')

@section('title', 'Ubah Program Studi')
@section('heading', 'Ubah Program Studi')

@section('content')
    @include('admin.study-programs._form', ['program' => $program])
@endsection
