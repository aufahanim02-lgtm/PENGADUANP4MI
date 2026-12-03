
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. USER
        |--------------------------------------------------------------------------
        */
        Schema::create('user', function (Blueprint $table) {
            $table->id('iduser');
            $table->string('nama', 100);
            $table->string('username', 50)->unique();
            $table->string('password', 255);
            $table->enum('role', ['admin', 'petugas']);
            $table->boolean('aktif')->default(true);
            $table->rememberToken();
            $table->timestamps();

            $table->index('role');
        });

        /*
        |--------------------------------------------------------------------------
        | 2. WILAYAH INDONESIA
        |--------------------------------------------------------------------------
        */
        Schema::create('wilayah', function (Blueprint $table) {
            $table->id('idwilayah');
            $table->string('provinsi', 100);
            $table->string('kabupaten', 100);
            $table->string('kecamatan', 100);
            $table->timestamps();

            $table->unique(
                ['provinsi', 'kabupaten', 'kecamatan'],
                'wilayah_unik'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | 3. NEGARA
        |--------------------------------------------------------------------------
        */
        Schema::create('negara', function (Blueprint $table) {
            $table->id('idnegara');
            $table->string('namnegara', 100)->unique();
            $table->string('kodeiso2', 2)->nullable()->unique();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | 4. PENGADU
        |--------------------------------------------------------------------------
        */
        Schema::create('pengadu', function (Blueprint $table) {
            $table->id('idpengadu');
            $table->string('nama', 100);
            $table->string('nik', 16)->unique();
            $table->string('nohp', 20);
            $table->text('alamat');

            $table->unsignedBigInteger('idwilayah')->nullable();

            $table->string('username', 50)->unique();
            $table->string('password', 255);
            $table->boolean('aktif')->default(true);
            $table->rememberToken();
            $table->timestamps();

            $table->foreign('idwilayah')
                ->references('idwilayah')
                ->on('wilayah')
                ->nullOnDelete();
        });

        /*
        |--------------------------------------------------------------------------
        | 5. KATEGORI
        |--------------------------------------------------------------------------
        */
        Schema::create('kategori', function (Blueprint $table) {
            $table->id('idkategori');
            $table->string('namakategori', 100)->unique();
            $table->text('keterangan')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | 6. PERUSAHAAN
        |--------------------------------------------------------------------------
        */
        Schema::create('perusahaan', function (Blueprint $table) {
            $table->id('idperusahaan');

            $table->unsignedBigInteger('idnegara');

            $table->string('namaperusahaan', 150);
            $table->text('alamat')->nullable();
            $table->string('nohp', 30)->nullable();
            $table->string('email', 150)->nullable();
            $table->boolean('aktif')->default(true);

            $table->timestamps();

            $table->foreign('idnegara')
                ->references('idnegara')
                ->on('negara')
                ->restrictOnDelete();

            $table->unique(
                ['idnegara', 'namaperusahaan'],
                'perusahaan_negara_unik'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | 7. PMI
        |--------------------------------------------------------------------------
        */
        Schema::create('pmi', function (Blueprint $table) {
            $table->id('idpmi');

            $table->unsignedBigInteger('idpengadu');
            $table->unsignedBigInteger('idnegara');
            $table->unsignedBigInteger('idperusahaan')->nullable();

            $table->string('nama', 100);
            $table->string('nik', 16)->nullable();
            $table->string('jeniskelamin', 20)->nullable();
            $table->date('tanggallahir')->nullable();
            $table->string('nohp', 20)->nullable();

            $table->text('alamat')->nullable();
            $table->text('alamatkerja')->nullable();

            $table->string('statuspmi', 50)->default('aktif');

            $table->timestamps();

            $table->foreign('idpengadu')
                ->references('idpengadu')
                ->on('pengadu')
                ->restrictOnDelete();

            $table->foreign('idnegara')
                ->references('idnegara')
                ->on('negara')
                ->restrictOnDelete();

            $table->foreign('idperusahaan')
                ->references('idperusahaan')
                ->on('perusahaan')
                ->nullOnDelete();

            $table->index('nik');
            $table->index('statuspmi');
            $table->index('idpengadu');
        });

        /*
        |--------------------------------------------------------------------------
        | 8. PENGADUAN
        |--------------------------------------------------------------------------
        */
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id('idpengaduan');

            $table->string('nomor_tiket', 50)->nullable()->unique();

            $table->unsignedBigInteger('idpengadu');
            $table->unsignedBigInteger('idpmi')->nullable();
            $table->unsignedBigInteger('idkategori');
            $table->unsignedBigInteger('idwilayah')->nullable();
            $table->unsignedBigInteger('iduser')->nullable();

            $table->string('judul', 200);
            $table->text('isi');

            $table->date('tanggal');
            $table->date('tanggalkejadian')->nullable();
            $table->text('lokasikejadian')->nullable();

            $table->string('status', 30)
                ->default('menunggu_verifikasi');

            $table->text('catatanpenolakan')->nullable();

            $table->timestamps();

            $table->foreign('idpengadu')
                ->references('idpengadu')
                ->on('pengadu')
                ->restrictOnDelete();

            $table->foreign('idpmi')
                ->references('idpmi')
                ->on('pmi')
                ->nullOnDelete();

            $table->foreign('idkategori')
                ->references('idkategori')
                ->on('kategori')
                ->restrictOnDelete();

            $table->foreign('idwilayah')
                ->references('idwilayah')
                ->on('wilayah')
                ->nullOnDelete();

            $table->foreign('iduser')
                ->references('iduser')
                ->on('user')
                ->nullOnDelete();

            $table->index('status');
            $table->index('tanggal');
        });

        /*
        |--------------------------------------------------------------------------
        | 9. BUKTI PENGADUAN
        |--------------------------------------------------------------------------
        */
        Schema::create('bukti', function (Blueprint $table) {
            $table->id('idbukti');

            $table->unsignedBigInteger('idpengaduan');

            $table->string('namafile', 255);
            $table->string('pathfile', 255);
            $table->string('jenisfile', 50)->nullable();
            $table->unsignedBigInteger('ukuranfile')->nullable();
            $table->string('keterangan', 255)->nullable();

            $table->timestamps();

            $table->foreign('idpengaduan')
                ->references('idpengaduan')
                ->on('pengaduan')
                ->cascadeOnDelete();
        });

        /*
        |--------------------------------------------------------------------------
        | 10. TINDAK LANJUT
        |--------------------------------------------------------------------------
        */
        Schema::create('tindaklanjut', function (Blueprint $table) {
            $table->id('idtindaklanjut');

            $table->unsignedBigInteger('idpengaduan');
            $table->unsignedBigInteger('iduser')->nullable();

            $table->text('keterangan');
            $table->date('tanggal');
            $table->string('status', 30)->default('diproses');

            $table->timestamps();

            $table->foreign('idpengaduan')
                ->references('idpengaduan')
                ->on('pengaduan')
                ->cascadeOnDelete();

            $table->foreign('iduser')
                ->references('iduser')
                ->on('user')
                ->nullOnDelete();
        });

        /*
        |--------------------------------------------------------------------------
        | 11. NOTIFIKASI PENGADU
        |--------------------------------------------------------------------------
        */
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id('idnotifikasi');

            $table->unsignedBigInteger('idpengaduan')->nullable();
            $table->unsignedBigInteger('idpengadu');

            $table->string('judul', 200);
            $table->text('pesan');

            $table->boolean('dibaca')->default(false);
            $table->timestamp('dibaca_pada')->nullable();

            $table->timestamps();

            $table->foreign('idpengaduan')
                ->references('idpengaduan')
                ->on('pengaduan')
                ->nullOnDelete();

            $table->foreign('idpengadu')
                ->references('idpengadu')
                ->on('pengadu')
                ->cascadeOnDelete();

            $table->index(['idpengadu', 'dibaca']);
        });

        /*
        |--------------------------------------------------------------------------
        | 12. RIWAYAT STATUS
        |--------------------------------------------------------------------------
        */
        Schema::create('riwayatstatus', function (Blueprint $table) {
            $table->id('idriwayatstatus');

            $table->unsignedBigInteger('idpengaduan');
            $table->unsignedBigInteger('iduser')->nullable();

            $table->string('statuslama', 30)->nullable();
            $table->string('statusbaru', 30);
            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->foreign('idpengaduan')
                ->references('idpengaduan')
                ->on('pengaduan')
                ->cascadeOnDelete();

            $table->foreign('iduser')
                ->references('iduser')
                ->on('user')
                ->nullOnDelete();
        });

        /*
        |--------------------------------------------------------------------------
        | 13. PENUGASAN PETUGAS
        |--------------------------------------------------------------------------
        */
        Schema::create('penugasan', function (Blueprint $table) {
            $table->id('idpenugasan');

            $table->unsignedBigInteger('idpengaduan');
            $table->unsignedBigInteger('iduser')->nullable();
            $table->unsignedBigInteger('idpemberi')->nullable();

            $table->text('catatan')->nullable();
            $table->timestamp('tanggalpenugasan');

            $table->timestamps();

            $table->foreign('idpengaduan')
                ->references('idpengaduan')
                ->on('pengaduan')
                ->cascadeOnDelete();

            $table->foreign('iduser')
                ->references('iduser')
                ->on('user')
                ->nullOnDelete();

            $table->foreign('idpemberi')
                ->references('iduser')
                ->on('user')
                ->nullOnDelete();

            $table->index('idpengaduan');
        });

        /*
        |--------------------------------------------------------------------------
        | 14. LOG AKTIVITAS
        |--------------------------------------------------------------------------
        */
        Schema::create('logaktivitas', function (Blueprint $table) {
            $table->id('idlogaktivitas');

            $table->unsignedBigInteger('iduser')->nullable();

            $table->string('aktivitas', 100);
            $table->string('modul', 100)->nullable();
            $table->text('deskripsi')->nullable();

            $table->string('ip', 45)->nullable();
            $table->text('user_agent')->nullable();

            $table->timestamps();

            $table->foreign('iduser')
                ->references('iduser')
                ->on('user')
                ->nullOnDelete();

            $table->index('aktivitas');
            $table->index('modul');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logaktivitas');
        Schema::dropIfExists('penugasan');
        Schema::dropIfExists('riwayatstatus');
        Schema::dropIfExists('notifikasi');
        Schema::dropIfExists('tindaklanjut');
        Schema::dropIfExists('bukti');
        Schema::dropIfExists('pengaduan');
        Schema::dropIfExists('pmi');
        Schema::dropIfExists('perusahaan');
        Schema::dropIfExists('kategori');
        Schema::dropIfExists('pengadu');
        Schema::dropIfExists('negara');
        Schema::dropIfExists('wilayah');
        Schema::dropIfExists('user');
    }
};
