
@extends('layouts.app')

@section('title', 'Tambah Anggota')

@section('page-title', 'Tambah Anggota')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Form Tambah Anggota</h3>
        </div>

        <form action="{{ route('anggotas.store') }}" method="POST">
            @csrf

            <div class="card-body">
                @include('anggota.form')
            </div>
        </form>
    </div>
@endsection
