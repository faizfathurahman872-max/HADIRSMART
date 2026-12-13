<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('sihadir:info', function () {
    $this->info('SIHADIR - Sistem Informasi Kehadiran Siswa siap dijalankan di Laragon.');
})->purpose('Menampilkan informasi aplikasi SIHADIR');
