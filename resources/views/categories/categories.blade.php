
@extends('layouts.app')

@section('title', 'Kategori Olahraga')

@section('content')

<h1>Kategori Olahraga</h1>

<p class="subtitle">
    Kelola data kategori olahraga SportaSpace.
</p>

@if(session('success'))
    <div class="alert success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert error">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<a href="/category/tambah" class="btn btn-primary">
    + Tambah Kategori
</a>

<a href="{{ route('cetak.pdf') }}"
   class="btn btn-primary"
   target="_blank">
    Cetak ke PDF
</a>

<div class="card">

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Ikon</th>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            @forelse($categories as $no => $category)

            <tr>
                <td>{{ $no + 1 }}</td>

                <td>{{ $category->ikon }}</td>

                <td>
                    {{ $category->nama }}
                </td>

                <td>
                    {{ $category->deskripsi }}
                </td>

                <td>
                    {{ $category->status }}
                </td>

                <td>
                    <a href="/category/edit/{{ $category->id }}"
                       class="btn btn-edit">
                        Edit
                    </a>

                    <a href="/category/hapus/{{ $category->id }}"
                       class="btn btn-delete">
                        Hapus
                    </a>
                </td>
            </tr>

            @empty

            <tr>
                <td colspan="6" style="text-align:center">
                    Belum ada data kategori.
                </td>
            </tr>

            @endforelse

        </tbody>
    </table>

</div>

@endsection
