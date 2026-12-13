@extends('layouts.admin')
@section('title', 'Tambah Data Hewan')

@section('content')
<div class="card shadow-sm border-0"><div class="card-body">
    <form action="{{ route('hewan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('hewan._form')
    </form>
</div></div>
@endsection
