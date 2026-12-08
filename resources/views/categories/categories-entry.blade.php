
@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')

<h1>Tambah Kategori Olahraga</h1>

<p class="subtitle">
    Masukkan informasi kategori olahraga baru.
</p>

<div class="card">

    <form action="/category/store" method="POST">

        @csrf

        <div class="form-group">
            <label>Nama Kategori</label>

            <input type="text"
                   name="nama"
                   value="{{ old('nama') }}"
                   placeholder="Contoh: Badminton"
                   required>

            @error('nama')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Ikon / Emoji</label>

            <input type="text"
                   name="ikon"
                   value="{{ old('ikon', '🏅') }}"
                   placeholder="Contoh: 🏸">
        </div>

        <div class="form-group">
            <label>Deskripsi</label>

            <textarea name="deskripsi"
                      rows="4"
                      placeholder="Deskripsi kategori"
                      required>{{ old('deskripsi') }}</textarea>

            @error('deskripsi')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Status</label>

            <select name="status">
                <option value="Aktif">Aktif</option>
                <option value="Nonaktif">Nonaktif</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Kategori
        </button>

        <a href="/category" class="btn btn-cancel">
            Batal
        </a>

    </form>

</div>

@endsection
