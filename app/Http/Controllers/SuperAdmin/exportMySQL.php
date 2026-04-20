<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class exportMySQL extends Controller
{
    //
    public function export()
    {
        $dbName = config('database.connections.mysql.database');

        // Ambil semua nama tabel dari INFORMATION_SCHEMA
        $tables = DB::select("SHOW TABLES");

        $sqlDump = "-- Backup database: {$dbName}\n-- Tanggal: " . date('Y-m-d H:i:s') . "\n\n";

        foreach ($tables as $table) {
            // Ambil nama tabel (kolomnya tergantung nama database)
            $tableName = $table->{"Tables_in_{$dbName}"};

            // Ambil struktur tabel
            $createTable = DB::select("SHOW CREATE TABLE {$tableName}");
            $sqlDump .= $createTable[0]->{'Create Table'} . ";\n\n";

            // Ambil data tabel
            $rows = DB::table($tableName)->get();
            foreach ($rows as $row) {
                $values = array_map(function ($val) {
                    return is_null($val) ? 'NULL' : "'" . addslashes($val) . "'";
                }, (array) $row);

                $sqlDump .= "INSERT INTO `{$tableName}` (`" . implode('`,`', array_keys((array) $row)) . "`) VALUES (" . implode(',', $values) . ");\n";
            }
            $sqlDump .= "\n";
        }

        $fileName = "backupVRaintomy-" . date('Y-m-d_H-i-s') . ".sql";

        return response($sqlDump, 200, [
            'Content-Type' => 'application/sql',
            'Content-Disposition' => "attachment; filename={$fileName}",
        ]);
    }
}