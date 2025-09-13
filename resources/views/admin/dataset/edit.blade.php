@extends('layouts.my_admin_layout')
@section('title', 'Dataset')
@section('content')
    <main class="content">
        <div class="container p-0">
            <h1 class="mb-3 fw-bold my-text-color">Edit Data</h1>
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('dataset.update', [$dataset->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nama_desa" class="form-label fw-bold my-text-color">Nama Desa</label>
                                <input type="text" class="form-control @error('nama_desa') is-invalid @enderror"
                                    id="nama_desa" value="{{ old('nama_desa', $dataset->nama_desa) }}" name="nama_desa">
                                @error('nama_desa')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            @foreach ($dataset->details as $k)
                                <div class="col-md-6 mb-3">
                                    <label
                                        class="form-label fw-bold my-text-color">{{ $k->kriteria->nama_kriteria }}</label>
                                    <div class="d-flex flex-row gap-3">
                                        <div class="form-check">
                                            <input
                                                class="form-check-input @error('kriteria_' . $k->kriteria->id) is-invalid @enderror"
                                                type="radio" name="{{ 'kriteria_' . $k->kriteria->id }}"
                                                id="{{ 'kriteria_' . $k->kriteria->id . '_ya' }}" value="1"
                                                @checked(old('kriteria_' . $k->kriteria->id, $k->status) == '1')>
                                            <label class="form-check-label"
                                                for="{{ 'kriteria_' . $k->kriteria->id . '_ya' }}">
                                                Ya
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input
                                                class="form-check-input @error('kriteria_' . $k->kriteria->id) is-invalid @enderror"
                                                type="radio" name="{{ 'kriteria_' . $k->kriteria->id }}"
                                                id="{{ 'kriteria_' . $k->kriteria->id . '_tidak' }}" value="0"
                                                @checked(old('kriteria_' . $k->kriteria->id, $k->status) == '0')>
                                            <label class="form-check-label"
                                                for="{{ 'kriteria_' . $k->kriteria->id . '_tidak' }}">
                                                Tidak
                                            </label>
                                        </div>
                                    </div>
                                    @error('kriteria_' . $k->kriteria->id)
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
