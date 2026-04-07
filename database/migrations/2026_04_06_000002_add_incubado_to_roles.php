<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('roles')->insert(['nombre_rol' => 'Incubado']);
    }

    public function down(): void
    {
        DB::table('roles')->where('nombre_rol', 'Incubado')->delete();
    }
};
