<?php
namespace App\Models;

Use Illuminate\Database\Eloquent\Factories\HasFactory;
Use Illuminate\Database\Eloquent\Model;

class MasterAlamat extends Model
{
    use HasFactory;

    protected $table = 'master_alamat';
    protected $fillable = ['provinsi', 'kota', 'kecamatan', 'kode_pos'];
}
?>