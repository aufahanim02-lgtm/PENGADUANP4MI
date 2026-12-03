
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bukti', function (Blueprint $table) {
            $table->unsignedBigInteger('iduser')
                ->nullable()
                ->after('idpengaduan');

            $table->foreign('iduser')
                ->references('iduser')
                ->on('user')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('bukti', function (Blueprint $table) {
            $table->dropForeign(['iduser']);
            $table->dropColumn('iduser');
        });
    }
};
