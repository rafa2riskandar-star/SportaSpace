
@extends('layouts.app')

@section('title', 'Hapus Kategori')

@section('content')

<h1>Hapus Kategori Olahraga</h1>

<div class="card">

    <h3>Apakah kamu yakin ingin menghapus kategori ini?</h3>

    <p>
        Nama Kategori:
        <strong>{{ $category->nama }}</strong>
    </p>

    <p>
        Deskripsi:
        {{ $category->deskripsi }}
    </p>

    <form action="/category/destroy/{{ $category->id }}"
          method="POST">

        @csrf
        @method('DELETE')

        <button type="submit" class="btn btn-delete">
            Ya, Hapus
        </button>

        <a href="/category" class="btn btn-cancel">
            Tidak
        </a>

    </form>

</div>

@endsection
