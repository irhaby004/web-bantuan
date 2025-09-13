@extends('layouts.my_admin_layout')
@section('title', 'Dashboard')
@section('content')
    <main class="content">
        <div class="container-fluid p-0">

            <h1 class="mb-4 fw-bold my-text-color">Selamat Datang Di Sistem Perbaikan Desa Dengan Metode Smarter</h1>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col mt-0">
                                <h5 class="card-title my-text-color">Jumlah Dataset</h5>
                            </div>

                            <div class="col-auto">
                                <div class="stat my-text-color">
                                    <i class="fa fa-database align-middle"></i>
                                </div>
                            </div>
                        </div>
                        <h1 class="mt-1 mb-3">{{ $dataset }}</h1>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </main>

@endsection
