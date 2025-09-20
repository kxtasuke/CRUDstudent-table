@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-tachometer-alt mr-2"></i>{{ __('Dashboard') }}
                    </h3>
                </div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle mr-2"></i>{{ session('status') }}
                            <button type="button" class="close" data-dismiss="alert">
                                <span>&times;</span>
                            </button>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card bg-primary">
                                <div class="card-body text-center">
                                    <i class="fas fa-users fa-3x mb-3 text-white"></i>
                                    <h4 class="text-white">Data Siswa</h4>
                                    <p class="text-white-50">Kelola data siswa sekolah</p>
                                    <a href="{{ route('student.index') }}" class="btn btn-light btn-sm">
                                        <i class="fas fa-arrow-right mr-1"></i>Lihat Data
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card bg-success">
                                <div class="card-body text-center">
                                    <i class="fas fa-plus-circle fa-3x mb-3 text-white"></i>
                                    <h4 class="text-white">Tambah Siswa</h4>
                                    <p class="text-white-50">Tambah data siswa baru</p>
                                    <a href="{{ route('student.create') }}" class="btn btn-light btn-sm">
                                        <i class="fas fa-plus mr-1"></i>Tambah Data
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Quick Stats</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-md-4">
                                            <h3 class="text-primary">{{ App\Models\Student::count() }}</h3>
                                            <p class="text-muted">Total Siswa</p>
                                        </div>
                                        <div class="col-md-4">
                                            <h3 class="text-success">{{ App\Models\Student::where('jenis_kelamin', 'L')->count() }}</h3>
                                            <p class="text-muted">Siswa Laki-laki</p>
                                        </div>
                                        <div class="col-md-4">
                                            <h3 class="text-info">{{ App\Models\Student::where('jenis_kelamin', 'P')->count() }}</h3>
                                            <p class="text-muted">Siswa Perempuan</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
