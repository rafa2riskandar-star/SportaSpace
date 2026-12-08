
@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')

<h1>Edit Kategori Olahraga</h1>

<p class="subtitle">
    Perbarui informasi kategori olahraga.
</p>

<div class="card">

    <form action="/category/update/{{ $category->id }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Kategori</label>

            <input type="text"
                   name="nama"
                   value="{{ old('nama', $category->nama) }}"
                   required>
        </div>

        <div class="form-group">
            <label>Ikon / Emoji</label>

            <input type="text"
                   name="ikon"
                   value="{{ old('ikon', $category->ikon) }}">
        </div>

        <div class="form-group">
            <label>Deskripsi</label>

            <textarea name="deskripsi"
                      rows="4"
                      required>{{ old('deskripsi', $category->deskripsi) }}</textarea>
        </div>

        <div class="form-group">
            <label>Status</label>

            <select name="status">
                <option value="Aktif"
                    {{ $category->status == 'Aktif' ? 'selected' : '' }}>
                    Aktif
                </option>

                <option value="Nonaktif"
                    {{ $category->status == 'Nonaktif' ? 'selected' : '' }}>
                    Nonaktif
                </option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            Update Kategori
        </button>

        <a href="/category" class="btn btn-cancel">
            Batal
        </a>

    </form>

</div>

@endsection
