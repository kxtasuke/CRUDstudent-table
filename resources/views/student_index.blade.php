@extends('layouts.app', ['title' => 'Data Siswa'])

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-users mr-2"></i>Data Siswa
                    </h3>
                    <a href="{{ route('student.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus mr-1"></i>Tambah Siswa
                    </a>
                </div>

                <div class="card-body">
                    <!-- Success/Error Messages -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert">
                                <span>&times;</span>
                            </button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle mr-2"></i>{{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert">
                                <span>&times;</span>
                            </button>
                        </div>
                    @endif

                    <!-- Search dan Filter -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <form method="GET" class="d-flex">
                                <input type="text" name="search" class="form-control"
                                       placeholder="Cari nama atau ID siswa..."
                                       value="{{ request('search') }}">
                                <button type="submit" class="btn btn-outline-secondary ml-2">
                                    <i class="fas fa-search mr-1"></i>cari
                                </button>
                            </form>
                        </div>
                        <div class="col-md-3">
                            <select name="jenis_kelamin" class="form-control"
                                    onchange="this.form.submit()">
                                <option value="">Semua Jenis Kelamin</option>
                                <option value="L" {{ request('jenis_kelamin') == 'L' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>
                                <option value="P" {{ request('jenis_kelamin') == 'P' ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="sort" class="form-control" onchange="this.form.submit()">
                                <option value="">Urutkan Berdasarkan</option>
                                <option value="nama" {{ request('sort') == 'nama' ? 'selected' : '' }}>
                                    Nama
                                </option>
                                <option value="IDsiswa" {{ request('sort') == 'IDsiswa' ? 'selected' : '' }}>
                                    ID Siswa
                                </option>
                                <option value="tanggal_lahir" {{ request('sort') == 'tanggal_lahir' ? 'selected' : '' }}>
                                    Tanggal Lahir
                                </option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <a href="{{ route('student.index') }}" class="btn btn-secondary btn-block">
                                <i class="fas fa-redo mr-1"></i>Reset
                            </a>
                        </div>
                    </div>

                    <!-- Info Pagination -->
                    @if($students->total() > 0)
                        <div class="mb-3">
                            <small class="text-muted">
                                Menampilkan {{ $students->firstItem() }} - {{ $students->lastItem() }}
                                dari {{ $students->total() }} data
                            </small>
                        </div>
                    @endif

                    <!-- Tabel Data -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="thead-dark">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="15%">
                                        <a href="?sort=IDsiswa&direction={{ request('direction') == 'asc' ? 'desc' : 'asc' }}"
                                           class="text-dark text-decoration-none">
                                            ID Siswa
                                            @if(request('sort') == 'IDsiswa')
                                                <i class="fas fa-sort-{{ request('direction') == 'asc' ? 'up' : 'down' }} ml-1"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th width="20%">
                                        <a href="?sort=nama&direction={{ request('direction') == 'asc' ? 'desc' : 'asc' }}"
                                           class="text-dark text-decoration-none">
                                            Nama
                                            @if(request('sort') == 'nama')
                                                <i class="fas fa-sort-{{ request('direction') == 'asc' ? 'up' : 'down' }} ml-1"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th width="10%">Jenis Kelamin</th>
                                    <th width="12%">
                                        <a href="?sort=tanggal_lahir&direction={{ request('direction') == 'asc' ? 'desc' : 'asc' }}"
                                           class="text-dark text-decoration-none">
                                            Tanggal Lahir
                                            @if(request('sort') == 'tanggal_lahir')
                                                <i class="fas fa-sort-{{ request('direction') == 'asc' ? 'up' : 'down' }} ml-1"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th width="25%">Alamat</th>
                                    <th width="13%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($students as $index => $student)
                                    <tr>
                                        <td>{{ $students->firstItem() + $index }}</td>
                                        <td>
                                            <span class="badge badge-info, text-dark">{{ $student->IDsiswa }}</span>
                                        </td>
                                        <td>
                                            <strong>{{ $student->nama }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge {{ $student->jenis_kelamin == 'L' ? 'badge-primary' : 'badge-pink' }}, text-dark">
                                                {{ $student->jenis_kelamin_lengkap }}
                                            </span>
                                        </td>
                                        <td>{{ $student->formatted_tanggal_lahir }}</td>
                                        <td>
                                            <span title="{{ $student->alamat }}">
                                                {{ Str::limit($student->alamat, 30) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('student.show', $student->id) }}"
                                                   class="btn btn-info" title="Lihat Detail">
                                                    <i class="fas fa-eye mr-1"></i>Detail
                                                </a>
                                                <a href="{{ route('student.edit', $student->id) }}"
                                                   class="btn btn-warning" title="Edit">
                                                    <i class="fas fa-edit mr-1"></i>Edit
                                                </a>
                                                <form method="POST" action="{{ route('student.destroy', $student->id) }}"
                                                      style="display: inline"
                                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus data siswa {{ $student->nama }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger" title="Hapus">
                                                        <i class="fas fa-trash mr-1"></i>Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fas fa-users fa-3x mb-3"></i>
                                                <h5>Tidak ada data siswa</h5>
                                                <p>Silakan tambah data siswa terlebih dahulu</p>
                                                <a href="{{ route('student.create') }}" class="btn btn-primary">
                                                    <i class="fas fa-plus mr-1"></i>Tambah Siswa
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($students->hasPages())
                        <div class="d-flex justify-content-center">
                            {{ $students->appends(request()->query())->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);

    // Confirm delete action
    $('.btn-danger').on('click', function(e) {
        if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
            e.preventDefault();
        }
    });
});
</script>
@endpush
@endsection
