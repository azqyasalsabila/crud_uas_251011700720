@extends('layouts.admin')
@section('title', 'Edit Data Hewan')

@section('content')
<div class="card shadow-sm border-0"><div class="card-body">
    <form action="{{ route('hewan.update', $hewan) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('hewan._form', ['hewan' => $hewan])
    </form>
</div></div>
@endsection
