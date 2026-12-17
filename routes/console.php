<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('hadirsmart:info', function () {
    $this->info('HADIRSMART - Sistem Informasi Kehadiran Siswa siap dijalankan di Laragon.');
})->purpose('Menampilkan informasi aplikasi HADIRSMART');
