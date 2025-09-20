<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Student extends Model
{
    protected $fillable = [
        'IDsiswa',
        'nama',
        'jenis_kelamin',
        'tanggal_lahir',
        'alamat'
    ];

    /**
     * Format tanggal lahir
     */
    public function getFormattedTanggalLahirAttribute()
    {
        return Carbon::parse($this->tanggal_lahir)->format('d/m/Y');
    }

    /**
     * Get jenis kelamin dalam format lengkap
     */
    public function getJenisKelaminLengkapAttribute()
    {
        return $this->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan';
    }
}
