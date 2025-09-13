@extends('layouts.my_layout')
@section('title', 'Rekomendasi')
@section('content')
    <div class="bg-light">
        <div class="container py-5">
            <h2 class="my-text-color text-center mb-5">Lihat Rekomendasi Perbaikan Desa</h2>
            <div class="row">
                <div class="col-12 mb-3">
                    <h4 class="my-text-color fw-bold mb-3">Kategori Perbaikan Desa</h4>
                    <table id="datatable" class="table table-bordered rounded w-100">
                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">Nama Desa</th>
                                <th class="text-center">ROC</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($datasets as $d)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $d->nama_desa }}</td>
                                    <td>{{ $d->roc }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>

@endsection
