<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Mahasiswa extends Model
{
use HasFactory;
protected $table = 'mahasiswa';
protected $fillable = [
'nim',
'nama',
'jenis_kelamin',
'email',
'alamat',
'program_studi_id'
];
// Relasi: Mahasiswa dimiliki oleh satu Program Studi
public function programStudi()
{
return $this->belongsTo(ProgramStudi::class, 'program_studi_id');
}
}