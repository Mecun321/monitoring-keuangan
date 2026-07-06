<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Mdata extends Model{

    public function lihatBackup()
{
    return DB::select("
        SELECT *
        FROM backup
        ORDER BY waktu DESC
    ");
}

public function lihatDetailBackup($id)
{
    return DB::select("
        SELECT *
        FROM backup_transaksi
        WHERE id_backup = ?
        ORDER BY tgl_jam DESC
    ", [$id]);
}
}