@extends('layouts.my_admin_layout')
@section('title', 'Dataset')
@section('content')
    <main class="content">
        <div class="container p-0">
            <h1 class="mb-3 fw-bold my-text-color">Data</h1>
            <div class="card">
                <div class="card-body">
                    <div class="d-flex mb-4 justify-content-end gap-2">
                        {{-- <a href="{{ route('dataset.import') }}" class="btn my-bg text-white p-2 px-4">
                            <i class="fa fa-file-excel fa-fw"></i>
                            Import 
                        </a> --}}
                        <a href="{{ route('dataset.create') }}" class="btn my-bg text-white p-2 px-4">
                            <i class="fa fa-plus fa-fw"></i>
                            Tambah Data
                        </a>
                        @can('resetDataset', App\Models\Dataset::class)
                            <form action="{{ route('dataset.reset_dataset') }}" class="d-inline-block reset-btn" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger p-2 px-4"><i class="fa fa-refresh fa-fw"></i> Reset
                                    Dataset</button>
                            </form>
                        @endcan
                    </div>
                    @include('components.flash-message')
                    <div class="table-responsive">
                        <table id="datatable" class="table table-bordered rounded w-100">
                            <thead>
                                <tr>
                                    <th class="text-center">No</th>
                                    <th class="text-center">Nama Desa</th>
                                    {{-- pemanggilan database kkriteria ke dataset --}}
                                    @foreach ($kriteria as $k)
                                        <th class="text-center">{{ $k->nama_kriteria }}</th>
                                    @endforeach
                                    @can('view-admin-settings')
                                        <th class="text-center"><i class="fa fa-cogs"></i></th>
                                    @endcan
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($datasets as $dataset)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td class="text-center">{{ $dataset->nama_desa }}</td> {{-- pemanggilan nama desa --}}
                                        @foreach ($dataset->details as $d)
                                            <td class="text-center">{{ $d->status == '1' ? 'Ya' : 'Tidak' }}
                                            </td>
                                        @endforeach
                                        @can('view-admin-settings')
                                            <td class="text-center text-nowrap">
                                                <a href="{{ route('dataset.edit', [$dataset->id]) }}"
                                                    class="btn my-bg text-white"><i class="fa fa-edit"></i></a>
                                                <form action="{{ route('dataset.destroy', [$dataset->id]) }}"
                                                    class="d-inline-block delete-btn" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger"><i
                                                            class="fa fa-trash"></i></button>
                                                </form>
                                            </td>
                                        @endcan
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            new DataTable('#datatable', {
                "columnDefs": [{
                    "orderable": false,
                    "targets": 4
                }]
            });

            const deleleBtn = document.querySelectorAll('.delete-btn')
            deleleBtn.forEach(el => {
                el.addEventListener('submit', function(e) {
                    e.preventDefault();

                    Swal.fire({
                        title: 'Apakah anda yakin?',
                        text: "Ingin menghapus data ini",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        confirmButtonText: 'Hapus',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.submit()
                        }
                    })
                })
            })

            const resetBtn = document.querySelector('.reset-btn')
            if (resetBtn) {
                resetBtn.addEventListener('submit', function(e) {
                    e.preventDefault();

                    Swal.fire({
                        title: 'Apakah anda yakin?',
                        text: "Ingin mereset dataset",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        confirmButtonText: 'Reset',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.submit()
                        }
                    })
                })
            }
        })
    </script>
@endsection
