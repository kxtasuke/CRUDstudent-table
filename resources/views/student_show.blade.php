@extends('layouts.app', ['title' => 'Detail Siswa'])

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-eye mr-2"></i>Detail Data Siswa
                    </h3>
                    <div>
                        <a href="{{ route('student.edit', $student->id) }}" class="btn btn-warning btn-sm mr-2">
                            <i class="fas fa-edit mr-1"></i>Edit
                        </a>
                        <a href="{{ route('student.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left mr-1"></i>Kembali
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item mb-3">
                                <label class="font-weight-bold">ID Siswa:</label>
                                <div class="mt-1">
                                    <span class="badge badge-info badge-lg">{{ $student->IDsiswa }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-item mb-3">
                                <label class="font-weight-bold">Nama Lengkap:</label>
                                <div class="mt-1">
                                    <h5>{{ $student->nama }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item mb-3">
                                <label class="font-weight-bold">Jenis Kelamin:</label>
                                <div class="mt-1">
                                    <span class="badge {{ $student->jenis_kelamin == 'L' ? 'badge-primary' : 'badge-pink' }} badge-lg">
                                        {{ $student->jenis_kelamin_lengkap }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-item mb-3">
                                <label class="font-weight-bold">Tanggal Lahir:</label>
                                <div class="mt-1">
                                    <i class="fas fa-calendar mr-2"></i>{{ $student->formatted_tanggal_lahir }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="info-item mb-3">
                        <label class="font-weight-bold">Alamat:</label>
                        <div class="mt-1">
                            <i class="fas fa-map-marker-alt mr-2"></i>{{ $student->alamat }}
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item mb-3">
                                <label class="font-weight-bold">Tanggal Dibuat:</label>
                                <div class="mt-1">
                                    <i class="fas fa-calendar-plus mr-2"></i>{{ $student->created_at->format('d/m/Y H:i') }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-item mb-3">
                                <label class="font-weight-bold">Terakhir Diupdate:</label>
                                <div class="mt-1">
                                    <i class="fas fa-calendar-check mr-2"></i>{{ $student->updated_at->format('d/m/Y H:i') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <div>
                            <a href="{{ route('student.edit', $student->id) }}" class="btn btn-warning">
                                <i class="fas fa-edit mr-1"></i>Edit Data
                            </a>
                        </div>
                        <div>
                            <form method="POST" action="{{ route('student.destroy', $student->id) }}"
                                  style="display: inline"
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus data siswa {{ $student->nama }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-trash mr-1"></i>Hapus Data
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.info-item {
    padding: 10px 0;
    border-bottom: 1px solid #f1f1f1;
}

.info-item:last-child {
    border-bottom: none;
}

.badge-lg {
    font-size: 0.9em;
    padding: 8px 12px;
}
</style>
@endpush
@endsection
