@extends('layouts.my_admin_layout')
@section('title', 'Dataset')
@section('content')
    <main class="content">
        <div class="container p-0">
            <h1 class="mb-3 fw-bold my-text-color">Tambah Data</h1>
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('dataset.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nama_desa" class="form-label fw-bold my-text-color">Nama Desa</label>
                                <input type="text" class="form-control @error('nama_desa') is-invalid @enderror"
                                    id="nama_desa" value="{{ old('nama_desa') }}" name="nama_desa">
                                @error('nama_desa')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            @foreach ($kriteria as $k)
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold my-text-color">{{ $k->nama_kriteria }}</label>
                                    <div class="d-flex flex-row gap-3">
                                        <div class="form-check">
                                            <input
                                                class="form-check-input @error('kriteria_' . $k->id) is-invalid @enderror"
                                                type="radio" name="{{ 'kriteria_' . $k->id }}"
                                                id="{{ 'kriteria_' . $k->id . '_ya' }}" value="1"
                                                @checked(old('kriteria_' . $k->id) == '1')>
                                            <label class="form-check-label" for="{{ 'kriteria_' . $k->id . '_ya' }}">
                                                Ya
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input
                                                class="form-check-input @error('kriteria_' . $k->id) is-invalid @enderror"
                                                type="radio" name="{{ 'kriteria_' . $k->id }}"
                                                id="{{ 'kriteria_' . $k->id . '_tidak' }}" value="0"
                                                @checked(old('kriteria_' . $k->id) == '0')>
                                            <label class="form-check-label" for="{{ 'kriteria_' . $k->id . '_tidak' }}">
                                                Tidak
                                            </label>
                                        </div>
                                    </div>
                                    @error('kriteria_' . $k->id)
                                        <div class="text-danger small">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            @endforeach
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn my-bg text-white p-2 px-4"><i
                                        class="fa fa-save fa-fw"></i>
                                    Simpan</button>
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('script')

@endsection
