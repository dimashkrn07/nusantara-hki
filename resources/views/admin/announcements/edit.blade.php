@extends('layouts.admin')

@section('title', 'Ubah Pengumuman')
@section('heading', 'Ubah Pengumuman')

@section('content')
    @include('admin.announcements._form', ['announcement' => $announcement])
@endsection
