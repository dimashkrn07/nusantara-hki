@extends('layouts.admin')

@section('title', 'Ubah Berita')
@section('heading', 'Ubah Berita')

@section('content')
    @include('admin.news._form', ['news' => $news])
@endsection
