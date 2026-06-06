<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proyek extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name_proyek',
        'jenis_proyek',
        'teknologi',
        'deskripsi',
        'status_proyek',
        'tanggal_mulai',
        'tanggal_selesai',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scope untuk filter status
    public function scopePerencanaan($query)
    {
        return $query->where('status_proyek', 'Perencanaan');
    }

    public function scopeProses($query)
    {
        return $query->where('status_proyek', 'Proses');
    }

    public function scopeRevisi($query)
    {
        return $query->where('status_proyek', 'Revisi');
    }

    public function scopeSelesai($query)
    {
        return $query->where('status_proyek', 'Selesai');
    }
}