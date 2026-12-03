<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class namaseederspengaduanp4mi extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            $now = now();

            /*
            |--------------------------------------------------------------------------
            | HELPER UNTUK INSERT ATAU UPDATE
            |--------------------------------------------------------------------------
            */

            $simpan = function ($tabel, $kunci, $data) use ($now) {
                DB::table($tabel)->updateOrInsert(
                    $kunci,
                    array_merge($data, [
                        'created_at' => $now,
                        'updated_at' => $now,
                    ])
                );

                return DB::table($tabel)
                    ->where($kunci)
                    ->value(array_key_first($kunci) === null
                        ? 'id'
                        : $this->kolomId($tabel));
            };

            /*
            |--------------------------------------------------------------------------
            | 1. USER
            |--------------------------------------------------------------------------
            */

            $simpan('user', ['username' => 'admin'], [
                'nama' => 'Administrator',
                'password' => Hash::make('123'),
                'role' => 'admin',
                'aktif' => true,
            ]);

            $simpan('user', ['username' => 'petugas1'], [
                'nama' => 'Petugas P4MI',
                'password' => Hash::make('123'),
                'role' => 'petugas',
                'aktif' => true,
            ]);

            $simpan('user', ['username' => 'petugas2'], [
                'nama' => 'Petugas P4MI 2',
                'password' => Hash::make('123'),
                'role' => 'petugas',
                'aktif' => true,
            ]);

            $idAdmin = DB::table('user')
                ->where('username', 'admin')
                ->value('iduser');

            $idPetugas1 = DB::table('user')
                ->where('username', 'petugas1')
                ->value('iduser');

            $idPetugas2 = DB::table('user')
                ->where('username', 'petugas2')
                ->value('iduser');

            /*
            |--------------------------------------------------------------------------
            | 2. WILAYAH
            |--------------------------------------------------------------------------
            */

            $wilayahData = [
                ['Aceh', 'Aceh Tamiang', 'Karang Baru'],
                ['Aceh', 'Aceh Tamiang', 'Kuala Simpang'],
                ['Aceh', 'Aceh Tamiang', 'Manyak Payed'],
                ['Aceh', 'Aceh Tamiang', 'Rantau'],
                ['Aceh', 'Aceh Tamiang', 'Banda Mulia'],
            ];

            foreach ($wilayahData as $wilayah) {
                $simpan('wilayah', [
                    'provinsi' => $wilayah[0],
                    'kabupaten' => $wilayah[1],
                    'kecamatan' => $wilayah[2],
                ], []);
            }

            $idWilayah = DB::table('wilayah')
                ->where('provinsi', 'Aceh')
                ->where('kabupaten', 'Aceh Tamiang')
                ->where('kecamatan', 'Karang Baru')
                ->value('idwilayah');

            /*
            |--------------------------------------------------------------------------
            | 3. NEGARA
            |--------------------------------------------------------------------------
            */

            $negaraData = [
                ['Malaysia', 'MY'],
                ['Singapura', 'SG'],
                ['Arab Saudi', 'SA'],
                ['Taiwan', 'TW'],
                ['Hong Kong', 'HK'],
                ['Jepang', 'JP'],
                ['Korea Selatan', 'KR'],
                ['Brunei Darussalam', 'BN'],
                ['Uni Emirat Arab', 'AE'],
                ['Qatar', 'QA'],
                ['Kuwait', 'KW'],
                ['Oman', 'OM'],
            ];

            foreach ($negaraData as $negara) {
                $simpan('negara', [
                    'kodeiso2' => $negara[1],
                ], [
                    'namnegara' => $negara[0],
                    'aktif' => true,
                ]);
            }

            $idMalaysia = DB::table('negara')
                ->where('kodeiso2', 'MY')
                ->value('idnegara');

            $idTaiwan = DB::table('negara')
                ->where('kodeiso2', 'TW')
                ->value('idnegara');

            $idArabSaudi = DB::table('negara')
                ->where('kodeiso2', 'SA')
                ->value('idnegara');

            /*
            |--------------------------------------------------------------------------
            | 4. PENGADU
            |--------------------------------------------------------------------------
            */

            $pengaduData = [
                [
                    'nama' => 'Andi Saputra',
                    'nik' => '1101010101010001',
                    'nohp' => '081234567801',
                    'alamat' => 'Karang Baru, Aceh Tamiang',
                    'username' => 'pengadu1',
                ],
                [
                    'nama' => 'Siti Aminah',
                    'nik' => '1101010101010002',
                    'nohp' => '081234567802',
                    'alamat' => 'Kuala Simpang, Aceh Tamiang',
                    'username' => 'pengadu2',
                ],
                [
                    'nama' => 'Budi Santoso',
                    'nik' => '1101010101010003',
                    'nohp' => '081234567803',
                    'alamat' => 'Rantau, Aceh Tamiang',
                    'username' => 'pengadu3',
                ],
                [
                    'nama' => 'Dewi Lestari',
                    'nik' => '1101010101010004',
                    'nohp' => '081234567804',
                    'alamat' => 'Manyak Payed, Aceh Tamiang',
                    'username' => 'pengadu4',
                ],
                [
                    'nama' => 'Rizki Ramadhan',
                    'nik' => '1101010101010005',
                    'nohp' => '081234567805',
                    'alamat' => 'Banda Mulia, Aceh Tamiang',
                    'username' => 'pengadu5',
                ],
            ];

            foreach ($pengaduData as $pengadu) {
                $simpan('pengadu', [
                    'username' => $pengadu['username'],
                ], [
                    'nama' => $pengadu['nama'],
                    'nik' => $pengadu['nik'],
                    'nohp' => $pengadu['nohp'],
                    'alamat' => $pengadu['alamat'],
                    'idwilayah' => $idWilayah,
                    'password' => Hash::make('123'),
                    'aktif' => true,
                ]);
            }

            $idPengadu1 = DB::table('pengadu')
                ->where('username', 'pengadu1')
                ->value('idpengadu');

            $idPengadu2 = DB::table('pengadu')
                ->where('username', 'pengadu2')
                ->value('idpengadu');

            $idPengadu3 = DB::table('pengadu')
                ->where('username', 'pengadu3')
                ->value('idpengadu');

            $idPengadu4 = DB::table('pengadu')
                ->where('username', 'pengadu4')
                ->value('idpengadu');

            $idPengadu5 = DB::table('pengadu')
                ->where('username', 'pengadu5')
                ->value('idpengadu');

            /*
            |--------------------------------------------------------------------------
            | 5. KATEGORI
            |--------------------------------------------------------------------------
            */

            $kategoriData = [
                ['Gaji Tidak Dibayar', 'Pengaduan terkait upah atau gaji yang tidak dibayarkan.'],
                ['Kekerasan Fisik', 'Pengaduan terkait kekerasan fisik terhadap PMI.'],
                ['Kekerasan Verbal', 'Pengaduan terkait kekerasan verbal.'],
                ['Penahanan Dokumen', 'Pengaduan terkait penahanan paspor atau dokumen.'],
                ['Pemutusan Hubungan Kerja', 'Pengaduan terkait pemutusan hubungan kerja.'],
                ['Jam Kerja Berlebihan', 'Pengaduan terkait jam kerja yang tidak sesuai.'],
                ['Penipuan', 'Pengaduan terkait penipuan terhadap PMI.'],
                ['Permasalahan Kontrak', 'Pengaduan terkait perjanjian kerja.'],
                ['Kecelakaan Kerja', 'Pengaduan terkait kecelakaan selama bekerja.'],
                ['Lainnya', 'Pengaduan permasalahan lainnya.'],
            ];

            foreach ($kategoriData as $kategori) {
                $simpan('kategori', [
                    'namakategori' => $kategori[0],
                ], [
                    'keterangan' => $kategori[1],
                    'aktif' => true,
                ]);
            }

            $idKategori1 = DB::table('kategori')
                ->where('namakategori', 'Gaji Tidak Dibayar')
                ->value('idkategori');

            $idKategori2 = DB::table('kategori')
                ->where('namakategori', 'Penahanan Dokumen')
                ->value('idkategori');

            $idKategori3 = DB::table('kategori')
                ->where('namakategori', 'Kekerasan Fisik')
                ->value('idkategori');

            /*
            |--------------------------------------------------------------------------
            | 6. PERUSAHAAN
            |--------------------------------------------------------------------------
            */

            $simpan('perusahaan', [
                'idnegara' => $idMalaysia,
                'namaperusahaan' => 'Perusahaan Contoh Malaysia',
            ], [
                'alamat' => 'Kuala Lumpur, Malaysia',
                'nohp' => null,
                'email' => null,
                'aktif' => true,
            ]);

            $simpan('perusahaan', [
                'idnegara' => $idTaiwan,
                'namaperusahaan' => 'Perusahaan Contoh Taiwan',
            ], [
                'alamat' => 'Taipei, Taiwan',
                'nohp' => null,
                'email' => null,
                'aktif' => true,
            ]);

            $simpan('perusahaan', [
                'idnegara' => $idArabSaudi,
                'namaperusahaan' => 'Perusahaan Contoh Arab Saudi',
            ], [
                'alamat' => 'Riyadh, Arab Saudi',
                'nohp' => null,
                'email' => null,
                'aktif' => true,
            ]);

            $idPerusahaanMalaysia = DB::table('perusahaan')
                ->where('idnegara', $idMalaysia)
                ->where('namaperusahaan', 'Perusahaan Contoh Malaysia')
                ->value('idperusahaan');

            $idPerusahaanTaiwan = DB::table('perusahaan')
                ->where('idnegara', $idTaiwan)
                ->where('namaperusahaan', 'Perusahaan Contoh Taiwan')
                ->value('idperusahaan');

            $idPerusahaanSaudi = DB::table('perusahaan')
                ->where('idnegara', $idArabSaudi)
                ->where('namaperusahaan', 'Perusahaan Contoh Arab Saudi')
                ->value('idperusahaan');

            /*
            |--------------------------------------------------------------------------
            | 7. PMI
            |--------------------------------------------------------------------------
            */

            $simpan('pmi', [
                'idpengadu' => $idPengadu1,
                'nama' => 'Andi Saputra',
            ], [
                'idnegara' => $idMalaysia,
                'idperusahaan' => $idPerusahaanMalaysia,
                'nik' => '1101010101010001',
                'jeniskelamin' => 'Laki-laki',
                'tanggallahir' => '1995-05-10',
                'nohp' => '081234567801',
                'alamat' => 'Karang Baru, Aceh Tamiang',
                'alamatkerja' => 'Kuala Lumpur, Malaysia',
                'statuspmi' => 'aktif',
            ]);

            $simpan('pmi', [
                'idpengadu' => $idPengadu2,
                'nama' => 'Siti Aminah',
            ], [
                'idnegara' => $idTaiwan,
                'idperusahaan' => $idPerusahaanTaiwan,
                'nik' => '1101010101010002',
                'jeniskelamin' => 'Perempuan',
                'tanggallahir' => '1998-08-15',
                'nohp' => '081234567802',
                'alamat' => 'Kuala Simpang, Aceh Tamiang',
                'alamatkerja' => 'Taipei, Taiwan',
                'statuspmi' => 'aktif',
            ]);

            $simpan('pmi', [
                'idpengadu' => $idPengadu3,
                'nama' => 'Budi Santoso',
            ], [
                'idnegara' => $idArabSaudi,
                'idperusahaan' => $idPerusahaanSaudi,
                'nik' => '1101010101010003',
                'jeniskelamin' => 'Laki-laki',
                'tanggallahir' => '1993-03-20',
                'nohp' => '081234567803',
                'alamat' => 'Rantau, Aceh Tamiang',
                'alamatkerja' => 'Riyadh, Arab Saudi',
                'statuspmi' => 'aktif',
            ]);

            $idPmi1 = DB::table('pmi')
                ->where('idpengadu', $idPengadu1)
                ->where('nama', 'Andi Saputra')
                ->value('idpmi');

            $idPmi2 = DB::table('pmi')
                ->where('idpengadu', $idPengadu2)
                ->where('nama', 'Siti Aminah')
                ->value('idpmi');

            $idPmi3 = DB::table('pmi')
                ->where('idpengadu', $idPengadu3)
                ->where('nama', 'Budi Santoso')
                ->value('idpmi');

            /*
            |--------------------------------------------------------------------------
            | 8. PENGADUAN
            |--------------------------------------------------------------------------
            */

            $pengaduanData = [
                [
                    'nomor_tiket' => 'P4MI-2026-0001',
                    'idpengadu' => $idPengadu1,
                    'idpmi' => $idPmi1,
                    'idkategori' => $idKategori1,
                    'iduser' => null,
                    'judul' => 'Gaji Belum Dibayarkan',
                    'isi' => 'Saya belum menerima pembayaran gaji selama dua bulan.',
                    'tanggal' => '2026-11-01',
                    'tanggalkejadian' => '2026-10-20',
                    'lokasikejadian' => 'Kuala Lumpur, Malaysia',
                    'status' => 'menunggu_verifikasi',
                    'catatanpenolakan' => null,
                ],
                [
                    'nomor_tiket' => 'P4MI-2026-0002',
                    'idpengadu' => $idPengadu2,
                    'idpmi' => $idPmi2,
                    'idkategori' => $idKategori2,
                    'iduser' => $idPetugas1,
                    'judul' => 'Paspor Ditahan Perusahaan',
                    'isi' => 'Paspor saya ditahan oleh pihak perusahaan.',
                    'tanggal' => '2026-11-02',
                    'tanggalkejadian' => '2026-10-25',
                    'lokasikejadian' => 'Taipei, Taiwan',
                    'status' => 'diproses',
                    'catatanpenolakan' => null,
                ],
                [
                    'nomor_tiket' => 'P4MI-2026-0003',
                    'idpengadu' => $idPengadu3,
                    'idpmi' => $idPmi3,
                    'idkategori' => $idKategori3,
                    'iduser' => $idPetugas2,
                    'judul' => 'Pengaduan Kekerasan Fisik',
                    'isi' => 'Saya mengalami kekerasan fisik di tempat kerja.',
                    'tanggal' => '2026-11-03',
                    'tanggalkejadian' => '2026-10-28',
                    'lokasikejadian' => 'Riyadh, Arab Saudi',
                    'status' => 'selesai',
                    'catatanpenolakan' => null,
                ],
            ];

            foreach ($pengaduanData as $pengaduan) {
                $nomorTiket = $pengaduan['nomor_tiket'];

                $simpan('pengaduan', [
                    'nomor_tiket' => $nomorTiket,
                ], $pengaduan);
            }

            $idPengaduan1 = DB::table('pengaduan')
                ->where('nomor_tiket', 'P4MI-2026-0001')
                ->value('idpengaduan');

            $idPengaduan2 = DB::table('pengaduan')
                ->where('nomor_tiket', 'P4MI-2026-0002')
                ->value('idpengaduan');

            $idPengaduan3 = DB::table('pengaduan')
                ->where('nomor_tiket', 'P4MI-2026-0003')
                ->value('idpengaduan');

            /*
            |--------------------------------------------------------------------------
            | 9. BUKTI PENGADUAN
            |--------------------------------------------------------------------------
            */

            $isiFile = 'File contoh bukti pengaduan untuk pengujian aplikasi P4MI.';

            Storage::disk('local')->put(
                'bukti/contoh/contoh-bukti.txt',
                $isiFile
            );

            $buktiData = [
                [
                    'idpengaduan' => $idPengaduan2,
                    'namafile' => 'contoh-bukti-1.txt',
                    'pathfile' => 'bukti/contoh/contoh-bukti.txt',
                    'jenisfile' => 'text/plain',
                    'ukuranfile' => strlen($isiFile),
                    'keterangan' => 'Bukti contoh pengaduan penahanan dokumen.',
                ],
                [
                    'idpengaduan' => $idPengaduan3,
                    'namafile' => 'contoh-bukti-2.txt',
                    'pathfile' => 'bukti/contoh/contoh-bukti.txt',
                    'jenisfile' => 'text/plain',
                    'ukuranfile' => strlen($isiFile),
                    'keterangan' => 'Bukti contoh pengaduan kekerasan fisik.',
                ],
            ];

            foreach ($buktiData as $bukti) {
                $simpan('bukti', [
                    'idpengaduan' => $bukti['idpengaduan'],
                    'namafile' => $bukti['namafile'],
                ], $bukti);
            }

            /*
            |--------------------------------------------------------------------------
            | 10. TINDAK LANJUT
            |--------------------------------------------------------------------------
            */

            $tindaklanjutData = [
                [
                    'idpengaduan' => $idPengaduan2,
                    'iduser' => $idPetugas1,
                    'keterangan' => 'Petugas sedang melakukan pemeriksaan pengaduan.',
                    'tanggal' => '2026-11-04',
                    'status' => 'diproses',
                ],
                [
                    'idpengaduan' => $idPengaduan3,
                    'iduser' => $idPetugas2,
                    'keterangan' => 'Pengaduan telah ditangani dan dinyatakan selesai.',
                    'tanggal' => '2026-11-05',
                    'status' => 'selesai',
                ],
            ];

            foreach ($tindaklanjutData as $tindaklanjut) {
                $simpan('tindaklanjut', [
                    'idpengaduan' => $tindaklanjut['idpengaduan'],
                    'tanggal' => $tindaklanjut['tanggal'],
                ], $tindaklanjut);
            }

            /*
            |--------------------------------------------------------------------------
            | 11. NOTIFIKASI PENGADU
            |--------------------------------------------------------------------------
            */

            $notifikasiData = [
                [
                    'idpengaduan' => $idPengaduan1,
                    'idpengadu' => $idPengadu1,
                    'judul' => 'Pengaduan Berhasil Dikirim',
                    'pesan' => 'Pengaduan kamu berhasil dikirim dan sedang menunggu verifikasi.',
                    'dibaca' => false,
                    'dibaca_pada' => null,
                ],
                [
                    'idpengaduan' => $idPengaduan2,
                    'idpengadu' => $idPengadu2,
                    'judul' => 'Pengaduan Sedang Diproses',
                    'pesan' => 'Pengaduan kamu sedang ditangani oleh petugas.',
                    'dibaca' => false,
                    'dibaca_pada' => null,
                ],
                [
                    'idpengaduan' => $idPengaduan3,
                    'idpengadu' => $idPengadu3,
                    'judul' => 'Pengaduan Selesai',
                    'pesan' => 'Pengaduan kamu telah selesai ditangani.',
                    'dibaca' => true,
                    'dibaca_pada' => $now,
                ],
            ];

            foreach ($notifikasiData as $notifikasi) {
                $simpan('notifikasi', [
                    'idpengaduan' => $notifikasi['idpengaduan'],
                    'idpengadu' => $notifikasi['idpengadu'],
                    'judul' => $notifikasi['judul'],
                ], $notifikasi);
            }

            /*
            |--------------------------------------------------------------------------
            | 12. RIWAYAT STATUS
            |--------------------------------------------------------------------------
            */

            $riwayatData = [
                [
                    'idpengaduan' => $idPengaduan1,
                    'iduser' => null,
                    'statuslama' => null,
                    'statusbaru' => 'menunggu_verifikasi',
                    'keterangan' => 'Pengaduan berhasil dibuat.',
                ],
                [
                    'idpengaduan' => $idPengaduan2,
                    'iduser' => null,
                    'statuslama' => null,
                    'statusbaru' => 'menunggu_verifikasi',
                    'keterangan' => 'Pengaduan berhasil dibuat.',
                ],
                [
                    'idpengaduan' => $idPengaduan2,
                    'iduser' => $idPetugas1,
                    'statuslama' => 'menunggu_verifikasi',
                    'statusbaru' => 'diverifikasi',
                    'keterangan' => 'Pengaduan telah diverifikasi petugas.',
                ],
                [
                    'idpengaduan' => $idPengaduan2,
                    'iduser' => $idPetugas1,
                    'statuslama' => 'diverifikasi',
                    'statusbaru' => 'diproses',
                    'keterangan' => 'Pengaduan mulai ditindaklanjuti.',
                ],
                [
                    'idpengaduan' => $idPengaduan3,
                    'iduser' => null,
                    'statuslama' => null,
                    'statusbaru' => 'menunggu_verifikasi',
                    'keterangan' => 'Pengaduan berhasil dibuat.',
                ],
                [
                    'idpengaduan' => $idPengaduan3,
                    'iduser' => $idPetugas2,
                    'statuslama' => 'menunggu_verifikasi',
                    'statusbaru' => 'diverifikasi',
                    'keterangan' => 'Pengaduan telah diverifikasi petugas.',
                ],
                [
                    'idpengaduan' => $idPengaduan3,
                    'iduser' => $idPetugas2,
                    'statuslama' => 'diverifikasi',
                    'statusbaru' => 'diproses',
                    'keterangan' => 'Pengaduan mulai ditindaklanjuti.',
                ],
                [
                    'idpengaduan' => $idPengaduan3,
                    'iduser' => $idPetugas2,
                    'statuslama' => 'diproses',
                    'statusbaru' => 'selesai',
                    'keterangan' => 'Pengaduan telah selesai ditangani.',
                ],
            ];

            foreach ($riwayatData as $riwayat) {
                $simpan('riwayatstatus', [
                    'idpengaduan' => $riwayat['idpengaduan'],
                    'statusbaru' => $riwayat['statusbaru'],
                    'keterangan' => $riwayat['keterangan'],
                ], $riwayat);
            }

            /*
            |--------------------------------------------------------------------------
            | 13. PENUGASAN PETUGAS
            |--------------------------------------------------------------------------
            */

            $penugasanData = [
                [
                    'idpengaduan' => $idPengaduan2,
                    'iduser' => $idPetugas1,
                    'idpemberi' => $idAdmin,
                    'catatan' => 'Ditugaskan untuk menangani pengaduan penahanan dokumen.',
                    'tanggalpenugasan' => '2026-11-03 09:00:00',
                ],
                [
                    'idpengaduan' => $idPengaduan3,
                    'iduser' => $idPetugas2,
                    'idpemberi' => $idAdmin,
                    'catatan' => 'Ditugaskan untuk menangani pengaduan kekerasan fisik.',
                    'tanggalpenugasan' => '2026-11-04 09:00:00',
                ],
            ];

            foreach ($penugasanData as $penugasan) {
                $simpan('penugasan', [
                    'idpengaduan' => $penugasan['idpengaduan'],
                    'iduser' => $penugasan['iduser'],
                ], $penugasan);
            }

            /*
            |--------------------------------------------------------------------------
            | 14. LOG AKTIVITAS
            |--------------------------------------------------------------------------
            */

            $logData = [
                [
                    'iduser' => $idAdmin,
                    'aktivitas' => 'Login',
                    'modul' => 'Auth',
                    'deskripsi' => 'Administrator masuk ke aplikasi.',
                    'ip' => '127.0.0.1',
                    'user_agent' => 'Seeder',
                ],
                [
                    'iduser' => $idAdmin,
                    'aktivitas' => 'Tambah Data',
                    'modul' => 'Kategori',
                    'deskripsi' => 'Data kategori pengaduan ditambahkan.',
                    'ip' => '127.0.0.1',
                    'user_agent' => 'Seeder',
                ],
                [
                    'iduser' => $idPetugas1,
                    'aktivitas' => 'Verifikasi Pengaduan',
                    'modul' => 'Pengaduan',
                    'deskripsi' => 'Petugas memverifikasi pengaduan nomor P4MI-2026-0002.',
                    'ip' => '127.0.0.1',
                    'user_agent' => 'Seeder',
                ],
                [
                    'iduser' => $idPetugas2,
                    'aktivitas' => 'Selesaikan Pengaduan',
                    'modul' => 'Pengaduan',
                    'deskripsi' => 'Petugas menyelesaikan pengaduan nomor P4MI-2026-0003.',
                    'ip' => '127.0.0.1',
                    'user_agent' => 'Seeder',
                ],
            ];

            foreach ($logData as $log) {
                $simpan('logaktivitas', [
                    'aktivitas' => $log['aktivitas'],
                    'modul' => $log['modul'],
                    'deskripsi' => $log['deskripsi'],
                ], $log);
            }
        });
    }

    private function kolomId(string $tabel): string
    {
        return [
            'user' => 'iduser',
            'wilayah' => 'idwilayah',
            'negara' => 'idnegara',
            'pengadu' => 'idpengadu',
            'kategori' => 'idkategori',
            'perusahaan' => 'idperusahaan',
            'pmi' => 'idpmi',
            'pengaduan' => 'idpengaduan',
            'bukti' => 'idbukti',
            'tindaklanjut' => 'idtindaklanjut',
            'notifikasi' => 'idnotifikasi',
            'riwayatstatus' => 'idriwayatstatus',
            'penugasan' => 'idpenugasan',
            'logaktivitas' => 'idlogaktivitas',
        ][$tabel];
    }
}
