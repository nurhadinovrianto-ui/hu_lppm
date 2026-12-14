<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $password = Hash::make('FICT2024');

        // ============================================================
        // 0. RESET / TRUNCATE DATA TRANSAKSIONAL DAN TAMBAHAN
        // ============================================================
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        $tablesToTruncate = [
            'stored_files', 'lapakhir_luaran_wajib', 'lapakhir_bukti_pengeluaran', 'penelitian_laporan_akhir',
            'lapkem_luaran_wajib', 'lapkem_bukti_pengeluaran', 'penelitian_laporan_kemajuan',
            'penelitian_catatan_harian_berkas', 'penelitian_catatan_harian', 'notifikasi',
            'penelitian_log_status', 'reviewer_form_penilaian', 'reviewer_identitas_proposal',
            'reviewer_penugasan', 'reviewer_sk', 'penelitian_mitra', 'penelitian_dokumen_pendukung',
            'penelitian_substansi', 'penelitian_kelompok_luaran', 'penelitian_kelompok_riset',
            'penelitian_anggota_non_dosen', 'penelitian_anggota_dosen', 'penelitian_rab',
            'penelitian_dana_diusulkan', 'dana_pencairan', 'penelitian_proposal', 'master_dokumen',
            'mst_mahasiswa', 'mst_berita', 'mst_pengumuman', 'mst_landing_carousel', 'mst_fitur_unggulan'
        ];

        foreach ($tablesToTruncate as $table) {
            DB::table($table)->truncate();
        }

        // Bersihkan data Master yang ditambahkan oleh seeder ini saja
        DB::table('mst_pengguna')->where('id_pengguna', '>', 5)->delete();
        DB::table('mst_dosen')->where('id_dosen', '>', 3)->delete();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // ============================================================
        // 1. TAMBAH DATA DOSEN (id_dosen 4 s.d. 12)
        // ============================================================
        $additionalDosen = [
            [
                'id_dosen' => 4,
                'nidn' => '0004040004', 'nip' => '197004042000031004',
                'nama_lengkap' => 'Prof. Dr. Ir. H. Suparman, M.T.',
                'gelar_depan' => 'Prof. Dr. Ir. H.', 'gelar_belakang' => 'M.T.',
                'jenis_kelamin' => 'L', 'tempat_lahir' => 'Karawang',
                'tanggal_lahir' => '1970-04-04',
                'email' => 'suparman@horizon.ac.id', 'no_hp' => '081234560004',
                'id_unit' => 6, 'jabatan_fungsional' => 'Guru Besar',
                'pangkat_golongan' => 'IV/d', 'pendidikan_terakhir' => 'S3',
                'sinta_id' => '6012345', 'sinta_score_3yr' => 150.00, 'sinta_score_overall' => 320.00, 'h_index' => 12,
                'google_scholar_id' => 'scholar_suparman', 'scopus_id' => 'scopus_suparman',
                'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'id_dosen' => 5,
                'nidn' => '0005050005', 'nip' => '198205052012012005',
                'nama_lengkap' => 'Diana Lestari, Ph.D.',
                'gelar_depan' => null, 'gelar_belakang' => 'Ph.D.',
                'jenis_kelamin' => 'P', 'tempat_lahir' => 'Purwakarta',
                'tanggal_lahir' => '1982-05-05',
                'email' => 'diana.lestari@horizon.ac.id', 'no_hp' => '081234560005',
                'id_unit' => 7, 'jabatan_fungsional' => 'Lektor Kepala',
                'pangkat_golongan' => 'IV/a', 'pendidikan_terakhir' => 'S3',
                'sinta_id' => '6012346', 'sinta_score_3yr' => 95.50, 'sinta_score_overall' => 180.20, 'h_index' => 8,
                'google_scholar_id' => 'scholar_diana', 'scopus_id' => 'scopus_diana',
                'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'id_dosen' => 6,
                'nidn' => '0006060006', 'nip' => '198806062016011006',
                'nama_lengkap' => 'Dr. Riza Fahlevi, M.Sc.',
                'gelar_depan' => 'Dr.', 'gelar_belakang' => 'M.Sc.',
                'jenis_kelamin' => 'L', 'tempat_lahir' => 'Medan',
                'tanggal_lahir' => '1988-06-06',
                'email' => 'riza.fahlevi@horizon.ac.id', 'no_hp' => '081234560006',
                'id_unit' => 6, 'jabatan_fungsional' => 'Lektor',
                'pangkat_golongan' => 'III/c', 'pendidikan_terakhir' => 'S3',
                'sinta_id' => '6012347', 'sinta_score_3yr' => 60.00, 'sinta_score_overall' => 110.00, 'h_index' => 5,
                'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'id_dosen' => 7,
                'nidn' => '0007070007', 'nip' => '199207072019011007',
                'nama_lengkap' => 'Eko Wijaya, M.Kom.',
                'gelar_depan' => null, 'gelar_belakang' => 'M.Kom.',
                'jenis_kelamin' => 'L', 'tempat_lahir' => 'Yogyakarta',
                'tanggal_lahir' => '1992-07-07',
                'email' => 'eko.wijaya@horizon.ac.id', 'no_hp' => '081234560007',
                'id_unit' => 6, 'jabatan_fungsional' => 'Asisten Ahli',
                'pangkat_golongan' => 'III/b', 'pendidikan_terakhir' => 'S2',
                'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'id_dosen' => 8,
                'nidn' => '0008080008', 'nip' => '199408082021012008',
                'nama_lengkap' => 'Rini Amalia, M.Si.',
                'gelar_depan' => null, 'gelar_belakang' => 'M.Si.',
                'jenis_kelamin' => 'P', 'tempat_lahir' => 'Semarang',
                'tanggal_lahir' => '1994-08-08',
                'email' => 'rini.amalia@horizon.ac.id', 'no_hp' => '081234560008',
                'id_unit' => 7, 'jabatan_fungsional' => 'Asisten Ahli',
                'pangkat_golongan' => 'III/b', 'pendidikan_terakhir' => 'S2',
                'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'id_dosen' => 9,
                'nidn' => '0009090009', 'nip' => '198709092015011009',
                'nama_lengkap' => 'Hendra Kurniawan, M.E.',
                'gelar_depan' => null, 'gelar_belakang' => 'M.E.',
                'jenis_kelamin' => 'L', 'tempat_lahir' => 'Surakarta',
                'tanggal_lahir' => '1987-09-09',
                'email' => 'hendra.kurniawan@horizon.ac.id', 'no_hp' => '081234560009',
                'id_unit' => 8, 'jabatan_fungsional' => 'Lektor',
                'pangkat_golongan' => 'III/c', 'pendidikan_terakhir' => 'S2',
                'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'id_dosen' => 10,
                'nidn' => '0010100010', 'nip' => '199110102018012010',
                'nama_lengkap' => 'Fitriani, M.Acc.',
                'gelar_depan' => null, 'gelar_belakang' => 'M.Acc.',
                'jenis_kelamin' => 'P', 'tempat_lahir' => 'Palembang',
                'tanggal_lahir' => '1991-10-10',
                'email' => 'fitriani@horizon.ac.id', 'no_hp' => '081234560010',
                'id_unit' => 8, 'jabatan_fungsional' => 'Asisten Ahli',
                'pangkat_golongan' => 'III/b', 'pendidikan_terakhir' => 'S2',
                'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'id_dosen' => 11,
                'nidn' => '0011110011', 'nip' => '197911112008011011',
                'nama_lengkap' => 'Dr. Bambang Hermawan, S.H., M.H.',
                'gelar_depan' => 'Dr.', 'gelar_belakang' => 'S.H., M.H.',
                'jenis_kelamin' => 'L', 'tempat_lahir' => 'Cirebon',
                'tanggal_lahir' => '1979-11-11',
                'email' => 'bambang.hermawan@horizon.ac.id', 'no_hp' => '081234560011',
                'id_unit' => 5, 'jabatan_fungsional' => 'Lektor Kepala',
                'pangkat_golongan' => 'IV/a', 'pendidikan_terakhir' => 'S3',
                'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'id_dosen' => 12,
                'nidn' => '0012120012', 'nip' => '198512122014022012',
                'nama_lengkap' => 'Ratna Sari, M.Pd.',
                'gelar_depan' => null, 'gelar_belakang' => 'M.Pd.',
                'jenis_kelamin' => 'P', 'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '1985-12-12',
                'email' => 'ratna.sari@horizon.ac.id', 'no_hp' => '081234560012',
                'id_unit' => 8, 'jabatan_fungsional' => 'Lektor',
                'pangkat_golongan' => 'III/c', 'pendidikan_terakhir' => 'S2',
                'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ]
        ];

        foreach ($additionalDosen as $dosen) {
            DB::table('mst_dosen')->insert($dosen);
        }

        // ============================================================
        // 2. TAMBAH DATA MAHASISWA
        // ============================================================
        $mahasiswa = [
            ['id_mahasiswa' => 1, 'nim' => '2021001001', 'nama_lengkap' => 'Andi Wijaya', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2003-01-10', 'email' => 'andi.wijaya@student.horizon.ac.id', 'no_hp' => '087711223301', 'id_unit' => 6, 'semester' => 6, 'tahun_angkatan' => 2021, 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id_mahasiswa' => 2, 'nim' => '2021001002', 'nama_lengkap' => 'Rara Lestari', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Bekasi', 'tanggal_lahir' => '2003-02-15', 'email' => 'rara.lestari@student.horizon.ac.id', 'no_hp' => '087711223302', 'id_unit' => 6, 'semester' => 6, 'tahun_angkatan' => 2021, 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id_mahasiswa' => 3, 'nim' => '2021002001', 'nama_lengkap' => 'Adi Saputra', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Tangerang', 'tanggal_lahir' => '2003-03-20', 'email' => 'adi.saputra@student.horizon.ac.id', 'no_hp' => '087711223303', 'id_unit' => 7, 'semester' => 6, 'tahun_angkatan' => 2021, 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id_mahasiswa' => 4, 'nim' => '2021002002', 'nama_lengkap' => 'Dewi Sartika', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Bogor', 'tanggal_lahir' => '2003-04-25', 'email' => 'dewi.sartika@student.horizon.ac.id', 'no_hp' => '087711223304', 'id_unit' => 7, 'semester' => 6, 'tahun_angkatan' => 2021, 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id_mahasiswa' => 5, 'nim' => '2022003001', 'nama_lengkap' => 'Gilang Ramadhan', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Depok', 'tanggal_lahir' => '2004-05-30', 'email' => 'gilang.r@student.horizon.ac.id', 'no_hp' => '087711223305', 'id_unit' => 8, 'semester' => 4, 'tahun_angkatan' => 2022, 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id_mahasiswa' => 6, 'nim' => '2022003002', 'nama_lengkap' => 'Citra Kirana', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Sukabumi', 'tanggal_lahir' => '2004-06-12', 'email' => 'citra.kirana@student.horizon.ac.id', 'no_hp' => '087711223306', 'id_unit' => 8, 'semester' => 4, 'tahun_angkatan' => 2022, 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
        ];

        foreach ($mahasiswa as $mhs) {
            DB::table('mst_mahasiswa')->insert($mhs);
        }

        // ============================================================
        // 3. TAMBAH DATA PENGGUNA (USERS)
        // ============================================================
        $users = [
            // Reviewer Internal
            [
                'id_pengguna' => 6, 'username' => 'suparman', 'email' => 'suparman@horizon.ac.id', 'password_hash' => $password, 'role' => 'DOSEN', 'id_dosen' => 4, 'id_mahasiswa' => null, 'id_unit' => 6, 'nama_lengkap' => 'Prof. Dr. Ir. H. Suparman, M.T.', 'no_hp' => '081234560004', 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_pengguna' => 7, 'username' => 'diana.lestari', 'email' => 'diana.lestari@horizon.ac.id', 'password_hash' => $password, 'role' => 'DOSEN', 'id_dosen' => 5, 'id_mahasiswa' => null, 'id_unit' => 7, 'nama_lengkap' => 'Diana Lestari, Ph.D.', 'no_hp' => '081234560005', 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now
            ],
            // Dosen Pengusul
            [
                'id_pengguna' => 8, 'username' => 'riza.fahlevi', 'email' => 'riza.fahlevi@horizon.ac.id', 'password_hash' => $password, 'role' => 'DOSEN', 'id_dosen' => 6, 'id_mahasiswa' => null, 'id_unit' => 6, 'nama_lengkap' => 'Dr. Riza Fahlevi, M.Sc.', 'no_hp' => '081234560006', 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_pengguna' => 9, 'username' => 'eko.wijaya', 'email' => 'eko.wijaya@horizon.ac.id', 'password_hash' => $password, 'role' => 'DOSEN', 'id_dosen' => 7, 'id_mahasiswa' => null, 'id_unit' => 6, 'nama_lengkap' => 'Eko Wijaya, M.Kom.', 'no_hp' => '081234560007', 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_pengguna' => 10, 'username' => 'rini.amalia', 'email' => 'rini.amalia@horizon.ac.id', 'password_hash' => $password, 'role' => 'DOSEN', 'id_dosen' => 8, 'id_mahasiswa' => null, 'id_unit' => 7, 'nama_lengkap' => 'Rini Amalia, M.Si.', 'no_hp' => '081234560008', 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_pengguna' => 11, 'username' => 'hendra.kurniawan', 'email' => 'hendra.kurniawan@horizon.ac.id', 'password_hash' => $password, 'role' => 'DOSEN', 'id_dosen' => 9, 'id_mahasiswa' => null, 'id_unit' => 8, 'nama_lengkap' => 'Hendra Kurniawan, M.E.', 'no_hp' => '081234560009', 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_pengguna' => 12, 'username' => 'fitriani', 'email' => 'fitriani@horizon.ac.id', 'password_hash' => $password, 'role' => 'DOSEN', 'id_dosen' => 10, 'id_mahasiswa' => null, 'id_unit' => 8, 'nama_lengkap' => 'Fitriani, M.Acc.', 'no_hp' => '081234560010', 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_pengguna' => 13, 'username' => 'bambang.hermawan', 'email' => 'bambang.hermawan@horizon.ac.id', 'password_hash' => $password, 'role' => 'DOSEN', 'id_dosen' => 11, 'id_mahasiswa' => null, 'id_unit' => 5, 'nama_lengkap' => 'Dr. Bambang Hermawan, S.H., M.H.', 'no_hp' => '081234560011', 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_pengguna' => 14, 'username' => 'ratna.sari', 'email' => 'ratna.sari@horizon.ac.id', 'password_hash' => $password, 'role' => 'DOSEN', 'id_dosen' => 12, 'id_mahasiswa' => null, 'id_unit' => 8, 'nama_lengkap' => 'Ratna Sari, M.Pd.', 'no_hp' => '081234560012', 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now
            ],
            // Keuangan
            [
                'id_pengguna' => 15, 'username' => 'keuangan', 'email' => 'keuangan@horizon.ac.id', 'password_hash' => $password, 'role' => 'KEUANGAN', 'id_dosen' => null, 'id_mahasiswa' => null, 'id_unit' => 2, 'nama_lengkap' => 'Bagian Keuangan LPPM', 'no_hp' => '089999999999', 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now
            ],
            // Mahasiswa
            [
                'id_pengguna' => 16, 'username' => 'andi.wijaya', 'email' => 'andi.wijaya@student.horizon.ac.id', 'password_hash' => $password, 'role' => 'MAHASISWA', 'id_dosen' => null, 'id_mahasiswa' => 1, 'id_unit' => 6, 'nama_lengkap' => 'Andi Wijaya', 'no_hp' => '087711223301', 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_pengguna' => 17, 'username' => 'rara.lestari', 'email' => 'rara.lestari@student.horizon.ac.id', 'password_hash' => $password, 'role' => 'MAHASISWA', 'id_dosen' => null, 'id_mahasiswa' => 2, 'id_unit' => 6, 'nama_lengkap' => 'Rara Lestari', 'no_hp' => '087711223302', 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_pengguna' => 18, 'username' => 'adi.saputra', 'email' => 'adi.saputra@student.horizon.ac.id', 'password_hash' => $password, 'role' => 'MAHASISWA', 'id_dosen' => null, 'id_mahasiswa' => 3, 'id_unit' => 7, 'nama_lengkap' => 'Adi Saputra', 'no_hp' => '087711223303', 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_pengguna' => 19, 'username' => 'dewi.sartika', 'email' => 'dewi.sartika@student.horizon.ac.id', 'password_hash' => $password, 'role' => 'MAHASISWA', 'id_dosen' => null, 'id_mahasiswa' => 4, 'id_unit' => 7, 'nama_lengkap' => 'Dewi Sartika', 'no_hp' => '087711223304', 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now
            ],
        ];

        foreach ($users as $user) {
            DB::table('mst_pengguna')->insert($user);
        }

        // ============================================================
        // 4. DATA SK REVIEWER
        // ============================================================
        $reviewerSK = [
            [
                'id_sk' => 1,
                'nomor_sk' => '012/SK-REV/LPPM/2024',
                'judul_sk' => 'Keputusan Ketua LPPM tentang Pengangkatan Reviewer Internal Tahun Anggaran 2024/2025',
                'tanggal_sk' => '2024-01-05',
                'file_sk_path' => 'uploads/sk/sk_reviewer_2024.pdf',
                'id_tahun' => 1,
                'id_operator' => 2,
                'keterangan' => 'SK Reviewer Internal 2024',
                'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_sk' => 2,
                'nomor_sk' => '008/SK-REV/LPPM/2025',
                'judul_sk' => 'Keputusan Ketua LPPM tentang Pengangkatan Reviewer Internal Tahun Anggaran 2025/2026',
                'tanggal_sk' => '2025-01-05',
                'file_sk_path' => 'uploads/sk/sk_reviewer_2025.pdf',
                'id_tahun' => 2,
                'id_operator' => 2,
                'keterangan' => 'SK Reviewer Internal 2025',
                'created_at' => $now, 'updated_at' => $now
            ]
        ];

        foreach ($reviewerSK as $sk) {
            DB::table('reviewer_sk')->insert($sk);
        }

        // ============================================================
        // 5. PROPOSAL PENELITIAN & PENGABDIAN (15 items)
        // ============================================================
        $proposals = [
            // 1. DRAFT - PENELITIAN - 2025/2026
            [
                'id_proposal' => 1, 'kode_proposal' => 'PROP-2025-PD-0001',
                'judul' => 'Sistem Pemantauan Kualitas Air Kolam Budidaya Ikan Nila Berbasis Sensor Nirkabel',
                'id_skema' => 1, 'id_tahun' => 2, 'id_bidang_fokus' => 4, 'id_rumpun_ilmu' => 5,
                'kelompok_skema' => 'Internal', 'ruang_lingkup' => 'NASIONAL', 'tahun_usulan' => 2025, 'tahun_pelaksanaan' => 2025,
                'lama_kegiatan' => 6, 'tema_penelitian' => 'Teknologi Akuakultur', 'topik_penelitian' => 'IoT Monitoring',
                'target_tkt' => 3, 'id_ketua' => 1, 'sinta_id_ketua' => '12345', 'sinta_score_3yr_ketua' => 30.00,
                'sinta_score_overall_ketua' => 60.00, 'h_index_ketua' => 2, 'status' => 'DRAFT',
                'tanggal_submit' => null, 'tanggal_didanai' => null, 'sk_path' => null, 'keterangan_status' => 'Draft usulan baru',
                'created_at' => $now, 'updated_at' => $now
            ],
            // 2. DRAFT - PENGABDIAN - 2025/2026
            [
                'id_proposal' => 2, 'kode_proposal' => 'PROP-2025-PKM-0002',
                'judul' => 'Pelatihan Digital Marketing untuk UMKM Pengrajin Sepatu di Karawang',
                'id_skema' => 4, 'id_tahun' => 2, 'id_bidang_fokus' => 5, 'id_rumpun_ilmu' => 7,
                'kelompok_skema' => 'Internal', 'ruang_lingkup' => 'REGIONAL', 'tahun_usulan' => 2025, 'tahun_pelaksanaan' => 2025,
                'lama_kegiatan' => 6, 'tema_penelitian' => 'Pemberdayaan UMKM', 'topik_penelitian' => 'E-Commerce',
                'target_tkt' => 5, 'id_ketua' => 3, 'sinta_id_ketua' => '12347', 'sinta_score_3yr_ketua' => 10.00,
                'sinta_score_overall_ketua' => 20.00, 'h_index_ketua' => 1, 'status' => 'DRAFT',
                'tanggal_submit' => null, 'tanggal_didanai' => null, 'sk_path' => null, 'keterangan_status' => 'Draft usulan PKM',
                'created_at' => $now, 'updated_at' => $now
            ],
            // 3. DIAJUKAN - PENELITIAN - 2025/2026
            [
                'id_proposal' => 3, 'kode_proposal' => 'PROP-2025-PT-0003',
                'judul' => 'Implementasi Edge Computing pada Grid Energi Surya untuk Optimalisasi Distribusi Daya',
                'id_skema' => 2, 'id_tahun' => 2, 'id_bidang_fokus' => 2, 'id_rumpun_ilmu' => 6,
                'kelompok_skema' => 'Internal', 'ruang_lingkup' => 'NASIONAL', 'tahun_usulan' => 2025, 'tahun_pelaksanaan' => 2025,
                'lama_kegiatan' => 12, 'tema_penelitian' => 'Energi Terbarukan', 'topik_penelitian' => 'Smart Grid',
                'target_tkt' => 4, 'id_ketua' => 2, 'sinta_id_ketua' => '12346', 'sinta_score_3yr_ketua' => 45.00,
                'sinta_score_overall_ketua' => 90.00, 'h_index_ketua' => 3, 'status' => 'DIAJUKAN',
                'tanggal_submit' => $now->copy()->subDays(5), 'tanggal_didanai' => null, 'sk_path' => null, 'keterangan_status' => 'Proposal diajukan oleh Ketua Pengusul.',
                'created_at' => $now->copy()->subDays(10), 'updated_at' => $now->copy()->subDays(5)
            ],
            // 4. DIAJUKAN - PENGABDIAN - 2025/2026
            [
                'id_proposal' => 4, 'kode_proposal' => 'PROP-2025-PKM-0004',
                'judul' => 'Penerapan Sistem Otomasi Penyiraman Tanaman Hidroponik di Kelompok Tani Sukamaju',
                'id_skema' => 5, 'id_tahun' => 2, 'id_bidang_fokus' => 4, 'id_rumpun_ilmu' => 5,
                'kelompok_skema' => 'Internal', 'ruang_lingkup' => 'REGIONAL', 'tahun_usulan' => 2025, 'tahun_pelaksanaan' => 2025,
                'lama_kegiatan' => 6, 'tema_penelitian' => 'Pertanian Modern', 'topik_penelitian' => 'Otomasi Hidroponik',
                'target_tkt' => 5, 'id_ketua' => 6, 'sinta_id_ketua' => '12348', 'sinta_score_3yr_ketua' => 25.00,
                'sinta_score_overall_ketua' => 50.00, 'h_index_ketua' => 2, 'status' => 'DIAJUKAN',
                'tanggal_submit' => $now->copy()->subDays(4), 'tanggal_didanai' => null, 'sk_path' => null, 'keterangan_status' => 'Proposal pengabdian diajukan.',
                'created_at' => $now->copy()->subDays(8), 'updated_at' => $now->copy()->subDays(4)
            ],
            // 5. DIREVIEW - PENELITIAN - 2025/2026
            [
                'id_proposal' => 5, 'kode_proposal' => 'PROP-2025-PD-0005',
                'judul' => 'Analisis Sentimen Opini Publik terhadap Kebijakan Pembangunan di Media Sosial Menggunakan Algoritma BERT',
                'id_skema' => 1, 'id_tahun' => 2, 'id_bidang_fokus' => 1, 'id_rumpun_ilmu' => 5,
                'kelompok_skema' => 'Internal', 'ruang_lingkup' => 'NASIONAL', 'tahun_usulan' => 2025, 'tahun_pelaksanaan' => 2025,
                'lama_kegiatan' => 8, 'tema_penelitian' => 'Kecerdasan Buatan', 'topik_penelitian' => 'NLP Sentimen',
                'target_tkt' => 3, 'id_ketua' => 7, 'sinta_id_ketua' => '12349', 'sinta_score_3yr_ketua' => 15.00,
                'sinta_score_overall_ketua' => 30.00, 'h_index_ketua' => 1, 'status' => 'DIREVIEW',
                'tanggal_submit' => $now->copy()->subDays(15), 'tanggal_didanai' => null, 'sk_path' => null, 'keterangan_status' => 'Reviewer ditugaskan, proposal dalam proses penilaian.',
                'created_at' => $now->copy()->subDays(20), 'updated_at' => $now->copy()->subDays(15)
            ],
            // 6. DIREVIEW - PENELITIAN - 2025/2026
            [
                'id_proposal' => 6, 'kode_proposal' => 'PROP-2025-PT-0006',
                'judul' => 'Pengembangan Prototipe Kursi Roda Listrik Cerdas dengan Kendali Sensor Otot (EMG)',
                'id_skema' => 2, 'id_tahun' => 2, 'id_bidang_fokus' => 3, 'id_rumpun_ilmu' => 6,
                'kelompok_skema' => 'Internal', 'ruang_lingkup' => 'NASIONAL', 'tahun_usulan' => 2025, 'tahun_pelaksanaan' => 2025,
                'lama_kegiatan' => 12, 'tema_penelitian' => 'Alat Kesehatan', 'topik_penelitian' => 'Sensor EMG',
                'target_tkt' => 5, 'id_ketua' => 8, 'sinta_id_ketua' => '12350', 'sinta_score_3yr_ketua' => 12.00,
                'sinta_score_overall_ketua' => 24.00, 'h_index_ketua' => 1, 'status' => 'DIREVIEW',
                'tanggal_submit' => $now->copy()->subDays(14), 'tanggal_didanai' => null, 'sk_path' => null, 'keterangan_status' => 'Sedang direview.',
                'created_at' => $now->copy()->subDays(20), 'updated_at' => $now->copy()->subDays(14)
            ],
            // 7. DIKEMBALIKAN (REVISI) - PENELITIAN - 2025/2026
            [
                'id_proposal' => 7, 'kode_proposal' => 'PROP-2025-PD-0007',
                'judul' => 'Perencanaan Strategis TI Menggunakan Framework COBIT 2019 pada LPSE Kabupaten Karawang',
                'id_skema' => 1, 'id_tahun' => 2, 'id_bidang_fokus' => 1, 'id_rumpun_ilmu' => 6,
                'kelompok_skema' => 'Internal', 'ruang_lingkup' => 'NASIONAL', 'tahun_usulan' => 2025, 'tahun_pelaksanaan' => 2025,
                'lama_kegiatan' => 6, 'tema_penelitian' => 'Tata Kelola TI', 'topik_penelitian' => 'COBIT 2019',
                'target_tkt' => 2, 'id_ketua' => 9, 'sinta_id_ketua' => '12351', 'sinta_score_3yr_ketua' => 38.00,
                'sinta_score_overall_ketua' => 76.00, 'h_index_ketua' => 2, 'status' => 'DIKEMBALIKAN',
                'tanggal_submit' => $now->copy()->subDays(12), 'tanggal_didanai' => null, 'sk_path' => null, 'keterangan_status' => 'Proposal dikembalikan oleh LPPM untuk direvisi. Silakan periksa komentar.',
                'created_at' => $now->copy()->subDays(18), 'updated_at' => $now->copy()->subDays(8)
            ],
            // 8. DITOLAK - PENELITIAN - 2025/2026
            [
                'id_proposal' => 8, 'kode_proposal' => 'PROP-2025-PD-0008',
                'judul' => 'Analisis Faktor Keterlambatan Pengumpulan Tugas Akhir Mahasiswa Selama Pandemi',
                'id_skema' => 1, 'id_tahun' => 2, 'id_bidang_fokus' => 5, 'id_rumpun_ilmu' => 7,
                'kelompok_skema' => 'Internal', 'ruang_lingkup' => 'NASIONAL', 'tahun_usulan' => 2025, 'tahun_pelaksanaan' => 2025,
                'lama_kegiatan' => 6, 'tema_penelitian' => 'Pendidikan Tinggi', 'topik_penelitian' => 'Evaluasi Belajar',
                'target_tkt' => 2, 'id_ketua' => 10, 'sinta_id_ketua' => '12352', 'sinta_score_3yr_ketua' => 8.00,
                'sinta_score_overall_ketua' => 16.00, 'h_index_ketua' => 0, 'status' => 'DITOLAK',
                'tanggal_submit' => $now->copy()->subDays(15), 'tanggal_didanai' => null, 'sk_path' => null, 'keterangan_status' => 'Proposal usulan Anda ditolak (tidak didanai).',
                'created_at' => $now->copy()->subDays(22), 'updated_at' => $now->copy()->subDays(10)
            ],
            // 9. DISETUJUI / DIDANAI - PENELITIAN - 2025/2026
            [
                'id_proposal' => 9, 'kode_proposal' => 'PROP-2025-PD-0009',
                'judul' => 'Optimasi Penjadwalan Mata Kuliah Menggunakan Algoritma Genetika Hybrid berbasis Cloud',
                'id_skema' => 1, 'id_tahun' => 2, 'id_bidang_fokus' => 1, 'id_rumpun_ilmu' => 5,
                'kelompok_skema' => 'Internal', 'ruang_lingkup' => 'NASIONAL', 'tahun_usulan' => 2025, 'tahun_pelaksanaan' => 2025,
                'lama_kegiatan' => 6, 'tema_penelitian' => 'Optimasi Penjadwalan', 'topik_penelitian' => 'Genetic Algorithm',
                'target_tkt' => 4, 'id_ketua' => 1, 'sinta_id_ketua' => '12345', 'sinta_score_3yr_ketua' => 30.00,
                'sinta_score_overall_ketua' => 60.00, 'h_index_ketua' => 2, 'status' => 'DISETUJUI',
                'tanggal_submit' => $now->copy()->subDays(40), 'tanggal_didanai' => $now->copy()->subDays(25)->toDateString(),
                'sk_path' => 'uploads/sk/sk_pemenang_hibah_2025.pdf', 'keterangan_status' => 'Proposal disetujui untuk didanai.',
                'created_at' => $now->copy()->subDays(50), 'updated_at' => $now->copy()->subDays(25)
            ],
            // 10. DISETUJUI / DIDANAI - PENELITIAN - 2025/2026
            [
                'id_proposal' => 10, 'kode_proposal' => 'PROP-2025-PT-0010',
                'judul' => 'Sistem Informasi Geografis Pemetaan Daerah Rawan Banjir Kabupaten Karawang berbasis Mobile',
                'id_skema' => 2, 'id_tahun' => 2, 'id_bidang_fokus' => 1, 'id_rumpun_ilmu' => 6,
                'kelompok_skema' => 'Internal', 'ruang_lingkup' => 'NASIONAL', 'tahun_usulan' => 2025, 'tahun_pelaksanaan' => 2025,
                'lama_kegiatan' => 12, 'tema_penelitian' => 'Peta Bencana', 'topik_penelitian' => 'Mobile GIS',
                'target_tkt' => 5, 'id_ketua' => 2, 'sinta_id_ketua' => '12346', 'sinta_score_3yr_ketua' => 45.00,
                'sinta_score_overall_ketua' => 90.00, 'h_index_ketua' => 3, 'status' => 'DISETUJUI',
                'tanggal_submit' => $now->copy()->subDays(42), 'tanggal_didanai' => $now->copy()->subDays(26)->toDateString(),
                'sk_path' => 'uploads/sk/sk_pemenang_hibah_2025.pdf', 'keterangan_status' => 'Proposal disetujui untuk didanai.',
                'created_at' => $now->copy()->subDays(55), 'updated_at' => $now->copy()->subDays(26)
            ],
            // 11. SELESAI - PENELITIAN - 2024/2025
            [
                'id_proposal' => 11, 'kode_proposal' => 'PROP-2024-PD-0011',
                'judul' => 'Analisis Kepuasan Pengguna Aplikasi Horizon Mobile menggunakan End-User Computing Satisfaction (EUCS)',
                'id_skema' => 1, 'id_tahun' => 1, 'id_bidang_fokus' => 1, 'id_rumpun_ilmu' => 7,
                'kelompok_skema' => 'Internal', 'ruang_lingkup' => 'NASIONAL', 'tahun_usulan' => 2024, 'tahun_pelaksanaan' => 2024,
                'lama_kegiatan' => 6, 'tema_penelitian' => 'Analisis Sistem', 'topik_penelitian' => 'EUCS Horizon Mobile',
                'target_tkt' => 3, 'id_ketua' => 3, 'sinta_id_ketua' => '12347', 'sinta_score_3yr_ketua' => 10.00,
                'sinta_score_overall_ketua' => 20.00, 'h_index_ketua' => 1, 'status' => 'SELESAI',
                'tanggal_submit' => $now->copy()->subMonths(14), 'tanggal_didanai' => $now->copy()->subMonths(13)->toDateString(),
                'sk_path' => 'uploads/sk/sk_pemenang_hibah_2024.pdf', 'keterangan_status' => 'Laporan akhir terverifikasi, usulan dinyatakan SELESAI.',
                'created_at' => $now->copy()->subMonths(15), 'updated_at' => $now->copy()->subMonths(5)
            ],
            // 12. SELESAI - PENELITIAN - 2024/2025
            [
                'id_proposal' => 12, 'kode_proposal' => 'PROP-2024-PT-0012',
                'judul' => 'Rancang Bangun Sistem Keamanan Kandang Ternak Sapi Pintar dengan Deteksi Gerak dan SMS Gateway',
                'id_skema' => 2, 'id_tahun' => 1, 'id_bidang_fokus' => 1, 'id_rumpun_ilmu' => 5,
                'kelompok_skema' => 'Internal', 'ruang_lingkup' => 'NASIONAL', 'tahun_usulan' => 2024, 'tahun_pelaksanaan' => 2024,
                'lama_kegiatan' => 12, 'tema_penelitian' => 'Sistem Pintar', 'topik_penelitian' => 'SMS Gateway Kandang',
                'target_tkt' => 5, 'id_ketua' => 6, 'sinta_id_ketua' => '12348', 'sinta_score_3yr_ketua' => 25.00,
                'sinta_score_overall_ketua' => 50.00, 'h_index_ketua' => 2, 'status' => 'SELESAI',
                'tanggal_submit' => $now->copy()->subMonths(14), 'tanggal_didanai' => $now->copy()->subMonths(13)->toDateString(),
                'sk_path' => 'uploads/sk/sk_pemenang_hibah_2024.pdf', 'keterangan_status' => 'Usulan selesai.',
                'created_at' => $now->copy()->subMonths(15), 'updated_at' => $now->copy()->subMonths(3)
            ],
            // 13. DIAJUKAN - PENGABDIAN - 2025/2026
            [
                'id_proposal' => 13, 'kode_proposal' => 'PROP-2025-PKM-0013',
                'judul' => 'Penyuluhan Kesadaran Hukum dan Pencegahan Cyberbullying di Kalangan Remaja SMA Horizon',
                'id_skema' => 5, 'id_tahun' => 2, 'id_bidang_fokus' => 5, 'id_rumpun_ilmu' => 3,
                'kelompok_skema' => 'Internal', 'ruang_lingkup' => 'NASIONAL', 'tahun_usulan' => 2025, 'tahun_pelaksanaan' => 2025,
                'lama_kegiatan' => 6, 'tema_penelitian' => 'Kesadaran Hukum', 'topik_penelitian' => 'Cyberbullying SMA',
                'target_tkt' => null, 'id_ketua' => 11, 'sinta_id_ketua' => '12353', 'sinta_score_3yr_ketua' => 50.00,
                'sinta_score_overall_ketua' => 100.00, 'h_index_ketua' => 4, 'status' => 'DIAJUKAN',
                'tanggal_submit' => $now->copy()->subDays(6), 'tanggal_didanai' => null, 'sk_path' => null, 'keterangan_status' => 'Proposal pengabdian diajukan.',
                'created_at' => $now->copy()->subDays(12), 'updated_at' => $now->copy()->subDays(6)
            ],
            // 14. DISETUJUI - PENGABDIAN - 2025/2026
            [
                'id_proposal' => 14, 'kode_proposal' => 'PROP-2025-PKM-0014',
                'judul' => 'Pendampingan Hukum Legalitas Usaha Mikro bagi Kelompok Pengrajin Anyaman Bambu',
                'id_skema' => 4, 'id_tahun' => 2, 'id_bidang_fokus' => 5, 'id_rumpun_ilmu' => 3,
                'kelompok_skema' => 'Internal', 'ruang_lingkup' => 'NASIONAL', 'tahun_usulan' => 2025, 'tahun_pelaksanaan' => 2025,
                'lama_kegiatan' => 6, 'tema_penelitian' => 'Legalitas Usaha Mikro', 'topik_penelitian' => 'Pengrajin Anyaman',
                'target_tkt' => null, 'id_ketua' => 11, 'sinta_id_ketua' => '12353', 'sinta_score_3yr_ketua' => 50.00,
                'sinta_score_overall_ketua' => 100.00, 'h_index_ketua' => 4, 'status' => 'DISETUJUI',
                'tanggal_submit' => $now->copy()->subDays(35), 'tanggal_didanai' => $now->copy()->subDays(24)->toDateString(),
                'sk_path' => 'uploads/sk/sk_pemenang_hibah_2025.pdf', 'keterangan_status' => 'Proposal disetujui.',
                'created_at' => $now->copy()->subDays(45), 'updated_at' => $now->copy()->subDays(24)
            ],
            // 15. DRAFT - PENGABDIAN - 2025/2026
            [
                'id_proposal' => 15, 'kode_proposal' => 'PROP-2025-PKM-0015',
                'judul' => 'Penerapan Manajemen Keuangan Sederhana untuk Ibu Rumah Tangga Desa Sukaharja',
                'id_skema' => 5, 'id_tahun' => 2, 'id_bidang_fokus' => 5, 'id_rumpun_ilmu' => 7,
                'kelompok_skema' => 'Internal', 'ruang_lingkup' => 'REGIONAL', 'tahun_usulan' => 2025, 'tahun_pelaksanaan' => 2025,
                'lama_kegiatan' => 6, 'tema_penelitian' => 'Manajemen Keuangan', 'topik_penelitian' => 'Literasi Keuangan Desa',
                'target_tkt' => null, 'id_ketua' => 9, 'sinta_id_ketua' => '12351', 'sinta_score_3yr_ketua' => 38.00,
                'sinta_score_overall_ketua' => 76.00, 'h_index_ketua' => 2, 'status' => 'DRAFT',
                'tanggal_submit' => null, 'tanggal_didanai' => null, 'sk_path' => null, 'keterangan_status' => 'Draft PKM baru.',
                'created_at' => $now, 'updated_at' => $now
            ]
        ];

        foreach ($proposals as $prop) {
            DB::table('penelitian_proposal')->insert($prop);
        }

        // ============================================================
        // 6. DANA DIUSULKAN & RAB
        // ============================================================
        foreach (range(3, 15) as $idProp) {
            $danaMinMax = [
                3 => 30000000, 4 => 12000000, 5 => 10000000, 6 => 22000000,
                7 => 15000000, 8 => 12000000, 9 => 15000000, 10 => 25000000,
                11 => 10000000, 12 => 20000000, 13 => 10000000, 14 => 12000000,
                15 => 8000000
            ];
            $dana = $danaMinMax[$idProp] ?? 15000000;
            $statusProp = DB::table('penelitian_proposal')->where('id_proposal', $idProp)->value('status');
            $danaDisetujui = in_array($statusProp, ['DISETUJUI', 'SELESAI']) ? $dana : null;

            // Dana Diusulkan
            DB::table('penelitian_dana_diusulkan')->insert([
                'id_proposal' => $idProp,
                'tahun_ke' => 1,
                'total_dana' => $dana,
                'dana_disetujui' => $danaDisetujui,
                'keterangan' => 'Rencana usulan dana tahun ke-1',
                'created_at' => $now, 'updated_at' => $now
            ]);

            // RAB (3 items per proposal)
            $rabs = [
                [
                    'id_proposal' => $idProp, 'tahun_ke' => 1,
                    'kelompok' => 'HONORARIUM', 'komponen' => 'Honorarium Pembantu Peneliti',
                    'item' => 'Honorarium Mahasiswa pembantu survey lapangan', 'satuan' => 'OB',
                    'harga_satuan' => 500000, 'volume' => 4.00, 'total' => 2000000, 'urutan' => 1,
                    'keterangan' => '2 Mahasiswa selama 2 bulan', 'created_at' => $now, 'updated_at' => $now
                ],
                [
                    'id_proposal' => $idProp, 'tahun_ke' => 1,
                    'kelompok' => 'BAHAN_HABIS_PAKAI', 'komponen' => 'Belanja Alat Tulis & Konsumsi Rapat',
                    'item' => 'Pembelian Kertas, Tinta Printer, Snack Rapat Koordinasi', 'satuan' => 'Paket',
                    'harga_satuan' => 1500000, 'volume' => 1.00, 'total' => 1500000, 'urutan' => 2,
                    'keterangan' => 'Alat tulis kantor dan konsumsi tim', 'created_at' => $now, 'updated_at' => $now
                ],
                [
                    'id_proposal' => $idProp, 'tahun_ke' => 1,
                    'kelompok' => 'PERJALANAN', 'komponen' => 'Perjalanan Dinas Survey Lapangan',
                    'item' => 'Uang Harian & Transportasi Survey Data Lapangan', 'satuan' => 'Trip',
                    'harga_satuan' => ($dana - 3500000), 'volume' => 1.00, 'total' => ($dana - 3500000), 'urutan' => 3,
                    'keterangan' => 'Transportasi dan penginapan survey lokasi', 'created_at' => $now, 'updated_at' => $now
                ]
            ];
            foreach ($rabs as $rab) {
                DB::table('penelitian_rab')->insert($rab);
            }
        }

        // ============================================================
        // 7. ANGGOTA DOSEN & MAHASISWA
        // ============================================================
        foreach (range(1, 15) as $idProp) {
            $ketuaId = DB::table('penelitian_proposal')->where('id_proposal', $idProp)->value('id_ketua');
            $anggotaDosenId = ($ketuaId == 6) ? 7 : (($ketuaId == 1) ? 2 : 6);
            
            DB::table('penelitian_anggota_dosen')->insert([
                'id_proposal' => $idProp,
                'id_dosen' => $anggotaDosenId,
                'peran' => 'ANGGOTA',
                'urutan' => 2,
                'tugas' => 'Membantu penyusunan desain sistem, perancangan metode penelitian, dan analisis data.',
                'created_at' => $now, 'updated_at' => $now
            ]);

            // Anggota non-dosen (Mahasiswa)
            $mhsId1 = ($idProp % 6) + 1; // Mahasiswa ID 1 s.d. 6
            $mhsRow = DB::table('mst_mahasiswa')->where('id_mahasiswa', $mhsId1)->first();

            if ($mhsRow) {
                DB::table('penelitian_anggota_non_dosen')->insert([
                    'id_proposal' => $idProp,
                    'jenis' => 'MAHASISWA',
                    'id_mahasiswa' => $mhsRow->id_mahasiswa,
                    'nama_lengkap' => $mhsRow->nama_lengkap,
                    'nim_nik' => $mhsRow->nim,
                    'id_unit' => $mhsRow->id_unit,
                    'email' => $mhsRow->email,
                    'no_hp' => $mhsRow->no_hp,
                    'peran' => 'Asisten Peneliti',
                    'tugas' => 'Melakukan survey lapangan, merekap data kuesioner, dan membantu administrasi laporan.',
                    'urutan' => 1,
                    'created_at' => $now, 'updated_at' => $now
                ]);
            }
        }

        // ============================================================
        // 8. KELOMPOK RISET, LUARAN, SUBSTANSI, PENDUKUNG, MITRA
        // ============================================================
        foreach (range(1, 15) as $idProp) {
            $judul = DB::table('penelitian_proposal')->where('id_proposal', $idProp)->value('judul');
            
            // Kelompok Riset
            DB::table('penelitian_kelompok_riset')->insert([
                'id_proposal' => $idProp,
                'nama_kelompok' => 'Kelompok Riset Rekayasa Teknologi Terapan (KR-RTT)',
                'deskripsi' => 'Fokus pada riset implementasi Internet of Things, Artificial Intelligence, dan Sistem Informasi Terintegrasi.',
                'created_at' => $now, 'updated_at' => $now
            ]);

            // Kelompok Luaran
            DB::table('penelitian_kelompok_luaran')->insert([
                'id_proposal' => $idProp,
                'id_jenis_luaran' => ($idProp % 2 == 0) ? 1 : 3,
                'target' => 'Publikasi artikel ilmiah pada Jurnal Sinta 3 atau Prosiding Seminar Nasional Horizon',
                'tahun_ke' => 1,
                'keterangan' => 'Draft luaran wajib tahun pertama',
                'id_bidang_strategis' => ($idProp % 5) + 1,
                'created_at' => $now, 'updated_at' => $now
            ]);

            // Substansi
            DB::table('penelitian_substansi')->insert([
                'id_proposal' => $idProp,
                'rumusan_masalah' => "Rumusan masalah dari penelitian terkait '" . $judul . "' berpusat pada minimnya solusi otomasi, efisiensi operasional, dan kebutuhan integrasi data yang andal untuk mendukung pengambilan keputusan.",
                'uraian_kegiatan' => "Kegiatan meliputi studi pustaka, observasi lapangan, pengembangan prototype, uji coba sistem, pengolahan data kuesioner, dan evaluasi performa.",
                'tujuan_penelitian' => "Penelitian ini bertujuan untuk memberikan rancang bangun solusi inovatif, mengukur efektivitas metode, dan mempublikasikan hasil sebagai kontribusi ilmiah.",
                'tinjauan_pustaka' => "Tinjauan pustaka mencakup referensi jurnal IEEE, Springer, dan jurnal nasional terakreditasi mengenai implementasi sistem informasi, IoT, dan algoritma penunjang.",
                'state_of_art' => "Kebaruan penelitian ini terletak pada integrasi sensor multi-parameter dan optimasi algoritma yang disesuaikan dengan kondisi lokal institusi/masyarakat sasaran.",
                'metode_penelitian' => "Metode menggunakan System Development Life Cycle (SDLC) / prototyping, disusul dengan eksperimen kuantitatif dan analisis korelasi.",
                'kelayakan' => "Tim memiliki keahlian di bidang pengembangan software, jaringan, dan manajemen. Laboratorium FIKT menyediakan peralatan komputer dan koneksi internet pendukung.",
                'dampak_penelitian' => "Meningkatkan literasi digital mitra sasaran, menghasilkan luaran publikasi ilmiah, dan menjadi referensi riset lanjutan.",
                'created_at' => $now, 'updated_at' => $now
            ]);

            // Dokumen Pendukung
            DB::table('penelitian_dokumen_pendukung')->insert([
                'id_proposal' => $idProp,
                'jenis_dokumen' => 'Dokumen Usulan Lengkap',
                'url_artikel' => null,
                'nama_jurnal' => null,
                'file_path' => 'uploads/proposals/substansi_proposal_' . $idProp . '.pdf',
                'keterangan' => 'File substansi proposal PDF hasil ekspor aplikasi.',
                'created_at' => $now, 'updated_at' => $now
            ]);

            // Mitra Penelitian (untuk proposal 9 s.d. 14)
            if ($idProp >= 9 && $idProp <= 14) {
                DB::table('penelitian_mitra')->insert([
                    'id_proposal' => $idProp,
                    'nama_mitra' => 'Bapak Mulyana (Ketua Kelompok Mitra)',
                    'institusi' => 'Kelompok Tani / UMKM Karawang Mandiri',
                    'alamat_institusi' => 'Jl. Proklamasi No. 45, Karawang Barat',
                    'surel' => 'mitra.karawang@gmail.com',
                    'surat_kesanggupan_path' => 'uploads/mitra/surat_mitra_' . $idProp . '.pdf',
                    'dana_kontribusi' => 0,
                    'keterangan' => 'Mitra bersedia menyediakan lahan uji coba dan koordinasi peserta.',
                    'created_at' => $now, 'updated_at' => $now
                ]);
            }
        }

        // ============================================================
        // 9. PENUGASAN REVIEWER & FORM PENILAIAN
        // ============================================================
        $penugasanReviewer = [
            [
                'id_penugasan' => 1, 'id_proposal' => 5, 'id_reviewer' => 4, 'id_sk' => 2, 'id_operator' => 2,
                'tanggal_tugas' => '2025-02-10', 'batas_review' => '2025-03-10', 'status' => 'BELUM', 'notif_terkirim' => 1,
                'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_penugasan' => 2, 'id_proposal' => 5, 'id_reviewer' => 5, 'id_sk' => 2, 'id_operator' => 2,
                'tanggal_tugas' => '2025-02-10', 'batas_review' => '2025-03-10', 'status' => 'BELUM', 'notif_terkirim' => 1,
                'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_penugasan' => 3, 'id_proposal' => 6, 'id_reviewer' => 4, 'id_sk' => 2, 'id_operator' => 2,
                'tanggal_tugas' => '2025-02-10', 'batas_review' => '2025-03-10', 'status' => 'SELESAI', 'notif_terkirim' => 1,
                'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_penugasan' => 4, 'id_proposal' => 6, 'id_reviewer' => 5, 'id_sk' => 2, 'id_operator' => 2,
                'tanggal_tugas' => '2025-02-10', 'batas_review' => '2025-03-10', 'status' => 'BELUM', 'notif_terkirim' => 1,
                'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_penugasan' => 5, 'id_proposal' => 7, 'id_reviewer' => 5, 'id_sk' => 2, 'id_operator' => 2,
                'tanggal_tugas' => '2025-02-10', 'batas_review' => '2025-03-10', 'status' => 'SELESAI', 'notif_terkirim' => 1,
                'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_penugasan' => 6, 'id_proposal' => 8, 'id_reviewer' => 4, 'id_sk' => 2, 'id_operator' => 2,
                'tanggal_tugas' => '2025-02-10', 'batas_review' => '2025-03-10', 'status' => 'SELESAI', 'notif_terkirim' => 1,
                'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_penugasan' => 7, 'id_proposal' => 9, 'id_reviewer' => 4, 'id_sk' => 2, 'id_operator' => 2,
                'tanggal_tugas' => '2025-02-10', 'batas_review' => '2025-03-10', 'status' => 'SELESAI', 'notif_terkirim' => 1,
                'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_penugasan' => 8, 'id_proposal' => 9, 'id_reviewer' => 5, 'id_sk' => 2, 'id_operator' => 2,
                'tanggal_tugas' => '2025-02-10', 'batas_review' => '2025-03-10', 'status' => 'SELESAI', 'notif_terkirim' => 1,
                'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_penugasan' => 9, 'id_proposal' => 10, 'id_reviewer' => 5, 'id_sk' => 2, 'id_operator' => 2,
                'tanggal_tugas' => '2025-02-10', 'batas_review' => '2025-03-10', 'status' => 'SELESAI', 'notif_terkirim' => 1,
                'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_penugasan' => 10, 'id_proposal' => 11, 'id_reviewer' => 4, 'id_sk' => 1, 'id_operator' => 2,
                'tanggal_tugas' => '2024-02-10', 'batas_review' => '2024-03-10', 'status' => 'SELESAI', 'notif_terkirim' => 1,
                'created_at' => $now->copy()->subYears(1), 'updated_at' => $now->copy()->subYears(1)
            ],
            [
                'id_penugasan' => 11, 'id_proposal' => 14, 'id_reviewer' => 5, 'id_sk' => 2, 'id_operator' => 2,
                'tanggal_tugas' => '2025-02-12', 'batas_review' => '2025-03-12', 'status' => 'SELESAI', 'notif_terkirim' => 1,
                'created_at' => $now, 'updated_at' => $now
            ]
        ];

        foreach ($penugasanReviewer as $tugas) {
            DB::table('reviewer_penugasan')->insert($tugas);
        }

        $formPenilaian = [
            [
                'id_penugasan' => 3,
                'kebaruan_kontribusi_ilmiah' => 9, 'kesesuaian_roadmap_prodi' => 9, 'rumusan_masalah_tujuan' => 10,
                'tinjauan_pustaka_state_of_art' => 8, 'metode_penelitian' => 9, 'kelayakan' => 9,
                'luaran_penelitian' => 10, 'rab' => 10, 'dampak_penelitian' => 10,
                'rekomendasi' => 'DISETUJUI', 'note_reviewer' => 'Topik yang sangat bagus untuk kemudahan mobilitas disabilitas, hardware prototype sudah cukup matang.',
                'total_skor' => 84, 'tanggal_review' => '2025-02-25 10:00:00',
                'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_penugasan' => 5,
                'kebaruan_kontribusi_ilmiah' => 7, 'kesesuaian_roadmap_prodi' => 8, 'rumusan_masalah_tujuan' => 8,
                'tinjauan_pustaka_state_of_art' => 7, 'metode_penelitian' => 7, 'kelayakan' => 7,
                'luaran_penelitian' => 8, 'rab' => 8, 'dampak_penelitian' => 8,
                'rekomendasi' => 'DIKEMBALIKAN', 'note_reviewer' => 'Perencanaan strategis terlalu umum. Harap revisi metode analisis penelitian dengan detail langkah kualitatif.',
                'total_skor' => 68, 'tanggal_review' => '2025-02-26 11:30:00',
                'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_penugasan' => 6,
                'kebaruan_kontribusi_ilmiah' => 5, 'kesesuaian_roadmap_prodi' => 6, 'rumusan_masalah_tujuan' => 6,
                'tinjauan_pustaka_state_of_art' => 5, 'metode_penelitian' => 6, 'kelayakan' => 6,
                'luaran_penelitian' => 7, 'rab' => 8, 'dampak_penelitian' => 6,
                'rekomendasi' => 'DITOLAK', 'note_reviewer' => 'Topik penelitian sangat sederhana, tidak memiliki kebaruan ilmiah (novelty). Layak diajukan sebagai karya ilmiah biasa, bukan hibah LPPM.',
                'total_skor' => 55, 'tanggal_review' => '2025-02-27 15:45:00',
                'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_penugasan' => 7,
                'kebaruan_kontribusi_ilmiah' => 9, 'kesesuaian_roadmap_prodi' => 10, 'rumusan_masalah_tujuan' => 10,
                'tinjauan_pustaka_state_of_art' => 9, 'metode_penelitian' => 10, 'kelayakan' => 10,
                'luaran_penelitian' => 10, 'rab' => 10, 'dampak_penelitian' => 10,
                'rekomendasi' => 'DISETUJUI', 'note_reviewer' => 'Metode algoritma genetika hybrid sangat layak untuk menyelesaikan masalah penjadwalan cloud.',
                'total_skor' => 88, 'tanggal_review' => '2025-02-28 09:00:00',
                'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_penugasan' => 8,
                'kebaruan_kontribusi_ilmiah' => 9, 'kesesuaian_roadmap_prodi' => 9, 'rumusan_masalah_tujuan' => 9,
                'tinjauan_pustaka_state_of_art' => 9, 'metode_penelitian' => 9, 'kelayakan' => 10,
                'luaran_penelitian' => 10, 'rab' => 10, 'dampak_penelitian' => 10,
                'rekomendasi' => 'DISETUJUI', 'note_reviewer' => 'Rencana luaran artikel di Sinta 3 dinilai realistis dan tim pengusul sangat kompeten.',
                'total_skor' => 85, 'tanggal_review' => '2025-03-01 14:00:00',
                'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_penugasan' => 9,
                'kebaruan_kontribusi_ilmiah' => 10, 'kesesuaian_roadmap_prodi' => 10, 'rumusan_masalah_tujuan' => 10,
                'tinjauan_pustaka_state_of_art' => 10, 'metode_penelitian' => 10, 'kelayakan' => 10,
                'luaran_penelitian' => 10, 'rab' => 10, 'dampak_penelitian' => 10,
                'rekomendasi' => 'DISETUJUI', 'note_reviewer' => 'Topik mitigasi bencana banjir sangat relevan untuk Karawang. Peta GIS berbasis mobile bernilai guna tinggi.',
                'total_skor' => 90, 'tanggal_review' => '2025-02-28 16:00:00',
                'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_penugasan' => 10,
                'kebaruan_kontribusi_ilmiah' => 9, 'kesesuaian_roadmap_prodi' => 9, 'rumusan_masalah_tujuan' => 9,
                'tinjauan_pustaka_state_of_art' => 9, 'metode_penelitian' => 9, 'kelayakan' => 10,
                'luaran_penelitian' => 10, 'rab' => 10, 'dampak_penelitian' => 10,
                'rekomendasi' => 'DISETUJUI', 'note_reviewer' => 'Analisis kuesioner EUCS pada sistem internal sangat bagus untuk rekomendasi pengembangan aplikasi kampus.',
                'total_skor' => 85, 'tanggal_review' => '2024-02-28 10:00:00',
                'created_at' => $now->copy()->subYears(1), 'updated_at' => $now->copy()->subYears(1)
            ],
            [
                'id_penugasan' => 11,
                'kebaruan_kontribusi_ilmiah' => 9, 'kesesuaian_roadmap_prodi' => 9, 'rumusan_masalah_tujuan' => 9,
                'tinjauan_pustaka_state_of_art' => 9, 'metode_penelitian' => 9, 'kelayakan' => 9,
                'luaran_penelitian' => 9, 'rab' => 10, 'dampak_penelitian' => 9,
                'rekomendasi' => 'DISETUJUI', 'note_reviewer' => 'Sangat bagus untuk legalitas usaha mikro pengrajin di desa.',
                'total_skor' => 82, 'tanggal_review' => '2025-03-01 10:00:00',
                'created_at' => $now, 'updated_at' => $now
            ]
        ];

        foreach ($formPenilaian as $penilaian) {
            DB::table('reviewer_form_penilaian')->insert($penilaian);
        }

        // ============================================================
        // 10. PENELITIAN LOG STATUS (MANUAL SYNC)
        // ============================================================
        foreach (range(1, 15) as $idProp) {
            $status = DB::table('penelitian_proposal')->where('id_proposal', $idProp)->value('status');
            $ketuaId = DB::table('penelitian_proposal')->where('id_proposal', $idProp)->value('id_ketua');
            $ketuaUserId = DB::table('mst_pengguna')->where('id_dosen', $ketuaId)->value('id_pengguna') ?? 1;

            if ($status == 'DRAFT') {
                DB::table('penelitian_log_status')->insert([
                    'id_proposal' => $idProp, 'status_lama' => null, 'status_baru' => 'DRAFT',
                    'id_pengguna' => $ketuaUserId, 'keterangan' => 'Draft usulan proposal berhasil dibuat.',
                    'created_at' => $now->copy()->subDays(2)
                ]);
            } elseif ($status == 'DIAJUKAN') {
                DB::table('penelitian_log_status')->insert([
                    ['id_proposal' => $idProp, 'status_lama' => null, 'status_baru' => 'DRAFT', 'id_pengguna' => $ketuaUserId, 'keterangan' => 'Draft usulan proposal berhasil dibuat.', 'created_at' => $now->copy()->subDays(6)],
                    ['id_proposal' => $idProp, 'status_lama' => 'DRAFT', 'status_baru' => 'DIAJUKAN', 'id_pengguna' => $ketuaUserId, 'keterangan' => 'Proposal diajukan oleh Ketua Pengusul.', 'created_at' => $now->copy()->subDays(5)]
                ]);
            } elseif ($status == 'DIREVIEW') {
                DB::table('penelitian_log_status')->insert([
                    ['id_proposal' => $idProp, 'status_lama' => null, 'status_baru' => 'DRAFT', 'id_pengguna' => $ketuaUserId, 'keterangan' => 'Draft usulan proposal berhasil dibuat.', 'created_at' => $now->copy()->subDays(15)],
                    ['id_proposal' => $idProp, 'status_lama' => 'DRAFT', 'status_baru' => 'DIAJUKAN', 'id_pengguna' => $ketuaUserId, 'keterangan' => 'Proposal diajukan oleh Ketua Pengusul.', 'created_at' => $now->copy()->subDays(12)],
                    ['id_proposal' => $idProp, 'status_lama' => 'DIAJUKAN', 'status_baru' => 'DIREVIEW', 'id_pengguna' => 2, 'keterangan' => 'Reviewer ditugaskan, proposal dalam proses penilaian.', 'created_at' => $now->copy()->subDays(10)]
                ]);
            } elseif ($status == 'DIKEMBALIKAN') {
                DB::table('penelitian_log_status')->insert([
                    ['id_proposal' => $idProp, 'status_lama' => null, 'status_baru' => 'DRAFT', 'id_pengguna' => $ketuaUserId, 'keterangan' => 'Draft usulan proposal berhasil dibuat.', 'created_at' => $now->copy()->subDays(15)],
                    ['id_proposal' => $idProp, 'status_lama' => 'DRAFT', 'status_baru' => 'DIAJUKAN', 'id_pengguna' => $ketuaUserId, 'keterangan' => 'Proposal diajukan oleh Ketua Pengusul.', 'created_at' => $now->copy()->subDays(12)],
                    ['id_proposal' => $idProp, 'status_lama' => 'DIAJUKAN', 'status_baru' => 'DIREVIEW', 'id_pengguna' => 2, 'keterangan' => 'Reviewer ditugaskan.', 'created_at' => $now->copy()->subDays(10)],
                    ['id_proposal' => $idProp, 'status_lama' => 'DIREVIEW', 'status_baru' => 'DIKEMBALIKAN', 'id_pengguna' => 2, 'keterangan' => 'Proposal dikembalikan oleh LPPM untuk direvisi. Silakan periksa komentar.', 'created_at' => $now->copy()->subDays(8)]
                ]);
            } elseif ($status == 'DITOLAK') {
                DB::table('penelitian_log_status')->insert([
                    ['id_proposal' => $idProp, 'status_lama' => null, 'status_baru' => 'DRAFT', 'id_pengguna' => $ketuaUserId, 'keterangan' => 'Draft usulan proposal berhasil dibuat.', 'created_at' => $now->copy()->subDays(20)],
                    ['id_proposal' => $idProp, 'status_lama' => 'DRAFT', 'status_baru' => 'DIAJUKAN', 'id_pengguna' => $ketuaUserId, 'keterangan' => 'Proposal diajukan oleh Ketua Pengusul.', 'created_at' => $now->copy()->subDays(15)],
                    ['id_proposal' => $idProp, 'status_lama' => 'DIAJUKAN', 'status_baru' => 'DIREVIEW', 'id_pengguna' => 2, 'keterangan' => 'Reviewer ditugaskan.', 'created_at' => $now->copy()->subDays(12)],
                    ['id_proposal' => $idProp, 'status_lama' => 'DIREVIEW', 'status_baru' => 'DITOLAK', 'id_pengguna' => 2, 'keterangan' => 'Proposal ditinjau dan dinyatakan DITOLAK.', 'created_at' => $now->copy()->subDays(10)]
                ]);
            } elseif ($status == 'DISETUJUI') {
                DB::table('penelitian_log_status')->insert([
                    ['id_proposal' => $idProp, 'status_lama' => null, 'status_baru' => 'DRAFT', 'id_pengguna' => $ketuaUserId, 'keterangan' => 'Draft usulan proposal berhasil dibuat.', 'created_at' => $now->copy()->subDays(40)],
                    ['id_proposal' => $idProp, 'status_lama' => 'DRAFT', 'status_baru' => 'DIAJUKAN', 'id_pengguna' => $ketuaUserId, 'keterangan' => 'Proposal diajukan oleh Ketua Pengusul.', 'created_at' => $now->copy()->subDays(35)],
                    ['id_proposal' => $idProp, 'status_lama' => 'DIAJUKAN', 'status_baru' => 'DIREVIEW', 'id_pengguna' => 2, 'keterangan' => 'Reviewer ditugaskan.', 'created_at' => $now->copy()->subDays(30)],
                    ['id_proposal' => $idProp, 'status_lama' => 'DIREVIEW', 'status_baru' => 'DISETUJUI', 'id_pengguna' => 2, 'keterangan' => 'Selamat! Proposal usulan Anda DISETUJUI oleh LPPM untuk didanai.', 'created_at' => $now->copy()->subDays(25)]
                ]);
            } elseif ($status == 'SELESAI') {
                DB::table('penelitian_log_status')->insert([
                    ['id_proposal' => $idProp, 'status_lama' => null, 'status_baru' => 'DRAFT', 'id_pengguna' => $ketuaUserId, 'keterangan' => 'Draft usulan proposal berhasil dibuat.', 'created_at' => $now->copy()->subMonths(14)],
                    ['id_proposal' => $idProp, 'status_lama' => 'DRAFT', 'status_baru' => 'DIAJUKAN', 'id_pengguna' => $ketuaUserId, 'keterangan' => 'Proposal diajukan oleh Ketua Pengusul.', 'created_at' => $now->copy()->subMonths(13)],
                    ['id_proposal' => $idProp, 'status_lama' => 'DIAJUKAN', 'status_baru' => 'DIREVIEW', 'id_pengguna' => 2, 'keterangan' => 'Reviewer ditugaskan.', 'created_at' => $now->copy()->subMonths(12)],
                    ['id_proposal' => $idProp, 'status_lama' => 'DIREVIEW', 'status_baru' => 'DISETUJUI', 'id_pengguna' => 2, 'keterangan' => 'Proposal usulan disetujui didanai.', 'created_at' => $now->copy()->subMonths(11)],
                    ['id_proposal' => $idProp, 'status_lama' => 'DISETUJUI', 'status_baru' => 'SELESAI', 'id_pengguna' => 2, 'keterangan' => 'Laporan akhir terverifikasi, usulan dinyatakan SELESAI.', 'created_at' => $now->copy()->subMonths(5)]
                ]);
            }
        }

        // ============================================================
        // 11. BUKU HARIAN / CATATAN HARIAN (LOGBOOK)
        // ============================================================
        // Proposal 9: 3 Catatan Harian
        DB::table('penelitian_catatan_harian')->insert([
            [
                'id_catatan' => 1, 'id_proposal' => 9, 'id_pengguna' => 3, 'tanggal_kegiatan' => '2025-04-15',
                'uraian_kegiatan' => 'Melakukan rapat koordinasi awal dengan tim peneliti (dosen anggota dan mahasiswa) untuk pembagian tugas spesifik dan rancangan timeline.',
                'persentase_kemajuan' => 10.00, 'ketercapaian' => 'Terbentuknya deskripsi tugas masing-masing anggota tim.',
                'total_berkas_upload' => 1, 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_catatan' => 2, 'id_proposal' => 9, 'id_pengguna' => 3, 'tanggal_kegiatan' => '2025-05-01',
                'uraian_kegiatan' => 'Melakukan studi literatur mendalam tentang optimasi algoritma genetika hybrid untuk penjadwalan serta menyiapkan server staging di AWS.',
                'persentase_kemajuan' => 25.00, 'ketercapaian' => 'Selesainya modul awal konfigurasi algoritma genetika standard.',
                'total_berkas_upload' => 1, 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_catatan' => 3, 'id_proposal' => 9, 'id_pengguna' => 3, 'tanggal_kegiatan' => '2025-05-15',
                'uraian_kegiatan' => 'Mengembangkan rancangan arsitektur database cloud dan tabel relasional penjadwalan.',
                'persentase_kemajuan' => 40.00, 'ketercapaian' => 'Arsitektur database cloud berhasil didefinisikan.',
                'total_berkas_upload' => 0, 'created_at' => $now, 'updated_at' => $now
            ]
        ]);
        DB::table('penelitian_catatan_harian_berkas')->insert([
            ['id_berkas' => 1, 'id_catatan' => 1, 'nama_berkas' => 'notulen_koordinasi.pdf', 'file_path' => 'uploads/logbook/berkas_1.pdf', 'ukuran_file' => 150000, 'created_at' => $now],
            ['id_berkas' => 2, 'id_catatan' => 2, 'nama_berkas' => 'studi_literatur.pdf', 'file_path' => 'uploads/logbook/berkas_2.pdf', 'ukuran_file' => 340000, 'created_at' => $now]
        ]);

        // Proposal 10: 4 Catatan Harian
        DB::table('penelitian_catatan_harian')->insert([
            [
                'id_catatan' => 4, 'id_proposal' => 10, 'id_pengguna' => 4, 'tanggal_kegiatan' => '2025-04-12',
                'uraian_kegiatan' => 'Mulai mengumpulkan titik koordinat rawan banjir di daerah Karawang Barat dan mendata riwayat banjir tahun lalu.',
                'persentase_kemajuan' => 20.00, 'ketercapaian' => 'Diperoleh 15 titik koordinat utama pemetaan banjir.',
                'total_berkas_upload' => 1, 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_catatan' => 5, 'id_proposal' => 10, 'id_pengguna' => 4, 'tanggal_kegiatan' => '2025-04-28',
                'uraian_kegiatan' => 'Merancang user interface (UI/UX) aplikasi pemetaan daerah rawan banjir untuk versi mobile Android.',
                'persentase_kemajuan' => 45.00, 'ketercapaian' => 'Wireframe UI/UX mobile aplikasi selesai.',
                'total_berkas_upload' => 1, 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_catatan' => 6, 'id_proposal' => 10, 'id_pengguna' => 4, 'tanggal_kegiatan' => '2025-05-10',
                'uraian_kegiatan' => 'Melakukan pengkodingan (coding) modul visualisasi Google Maps GIS dan filter tingkat kerawanan banjir.',
                'persentase_kemajuan' => 75.00, 'ketercapaian' => 'Aplikasi mobile dapat merender peta dengan titik koordinat banjir.',
                'total_berkas_upload' => 0, 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_catatan' => 7, 'id_proposal' => 10, 'id_pengguna' => 4, 'tanggal_kegiatan' => '2025-05-22',
                'uraian_kegiatan' => 'Melakukan uji coba aplikasi di lapangan bersama kelompok tani dan masyarakat lokal di Karawang Barat.',
                'persentase_kemajuan' => 90.00, 'ketercapaian' => 'Aplikasi lolos uji performa dan kesesuaian koordinat GPS.',
                'total_berkas_upload' => 1, 'created_at' => $now, 'updated_at' => $now
            ]
        ]);
        DB::table('penelitian_catatan_harian_berkas')->insert([
            ['id_berkas' => 3, 'id_catatan' => 4, 'nama_berkas' => 'koordinat_titik_banjir.xlsx', 'file_path' => 'uploads/logbook/berkas_4.xlsx', 'ukuran_file' => 45000, 'created_at' => $now],
            ['id_berkas' => 4, 'id_catatan' => 5, 'nama_berkas' => 'desain_ui_ux.pdf', 'file_path' => 'uploads/logbook/berkas_5.pdf', 'ukuran_file' => 1200000, 'created_at' => $now],
            ['id_berkas' => 5, 'id_catatan' => 7, 'nama_berkas' => 'dokumentasi_lapangan.jpg', 'file_path' => 'uploads/logbook/berkas_7.jpg', 'ukuran_file' => 560000, 'created_at' => $now]
        ]);

        // ============================================================
        // 12. LAPORAN KEMAJUAN (LAPKEM)
        // ============================================================
        // Proposal 9: Laporan Kemajuan DRAFT
        DB::table('penelitian_laporan_kemajuan')->insert([
            'id_lapkemajuan' => 1, 'id_proposal' => 9, 'tahun_ke' => 1,
            'ringkasan' => 'Penelitian optimasi penjadwalan mata kuliah ini telah berjalan sekitar 40% dari rencana. Algoritma genetika hybrid telah didesain dan siap diintegrasikan dengan database cloud.',
            'keyword' => 'Optimasi Penjadwalan, Algoritma Genetika Hybrid, Cloud Computing',
            'persentase_dana_terserap' => 35.00, 'status' => 'DRAFT', 'tanggal_submit' => null,
            'created_at' => $now, 'updated_at' => $now
        ]);
        DB::table('lapkem_bukti_pengeluaran')->insert([
            'id_lapkemajuan' => 1, 'deskripsi' => 'Pembelian ATK dan cetak draft proposal', 'jumlah' => 500000,
            'tanggal' => '2025-04-18', 'file_path' => 'uploads/pengeluaran/kuitansi_atk_9.pdf', 'created_at' => $now
        ]);
        DB::table('lapkem_luaran_wajib')->insert([
            'id_lapkemajuan' => 1, 'status_artikel' => 'DRAFT', 'status_penulis' => 'Penulis Pertama',
            'nama_jurnal' => 'Jurnal Teknologi Informasi Horizon', 'eissn' => '2345-6789', 'lembaga_indeks' => 'Sinta 3',
            'url_jurnal' => 'http://jurnal.horizon.ac.id/jti', 'judul_artikel' => 'Optimasi Penjadwalan Cloud Berbasis Genetika Hybrid',
            'file_dokumen' => null, 'file_naskah' => 'uploads/luaran/naskah_draft_9.pdf', 'file_bukti_submit' => null,
            'keterangan' => 'Naskah luaran wajib berstatus draft.', 'created_at' => $now, 'updated_at' => $now
        ]);

        // Proposal 10: Laporan Kemajuan SELESAI
        DB::table('penelitian_laporan_kemajuan')->insert([
            'id_lapkemajuan' => 2, 'id_proposal' => 10, 'tahun_ke' => 1,
            'ringkasan' => 'Telah diselesaikan pengembangan aplikasi Mobile GIS pemetaan banjir dengan akurasi koordinat 92%. Laporan ini merinci serapan dana 70% dan draf artikel luaran wajib yang telah disubmit.',
            'keyword' => 'Mobile GIS, Banjir Karawang, Mitigasi Bencana',
            'persentase_dana_terserap' => 70.00, 'status' => 'SELESAI', 'tanggal_submit' => $now->copy()->subDays(2),
            'created_at' => $now->copy()->subDays(5), 'updated_at' => $now->copy()->subDays(2)
        ]);
        DB::table('lapkem_bukti_pengeluaran')->insert([
            [
                'id_lapkemajuan' => 2, 'deskripsi' => 'Konsumsi rapat lapangan dan koordinasi mitra', 'jumlah' => 1500000,
                'tanggal' => '2025-04-14', 'file_path' => 'uploads/pengeluaran/kuitansi_makan_10.pdf', 'created_at' => $now
            ],
            [
                'id_lapkemajuan' => 2, 'deskripsi' => 'Biaya transportasi sewa mobil survey lokasi Karawang Barat', 'jumlah' => 2500000,
                'tanggal' => '2025-04-15', 'file_path' => 'uploads/pengeluaran/kuitansi_transport_10.pdf', 'created_at' => $now
            ]
        ]);
        DB::table('lapkem_luaran_wajib')->insert([
            'id_lapkemajuan' => 2, 'status_artikel' => 'SUBMITTED', 'status_penulis' => 'Penulis Pertama',
            'nama_jurnal' => 'Jurnal Sistem Informasi Nasional', 'eissn' => '2567-8910', 'lembaga_indeks' => 'Sinta 3',
            'url_jurnal' => 'http://jsin.journal.or.id', 'judul_artikel' => 'Sistem Informasi Pemetaan Kerawanan Banjir Karawang Barat Berbasis Mobile GIS',
            'file_dokumen' => 'uploads/luaran/artikel_lengkap_10.pdf', 'file_naskah' => 'uploads/luaran/naskah_kirim_10.pdf', 'file_bukti_submit' => 'uploads/luaran/bukti_submit_10.pdf',
            'keterangan' => 'Sudah disubmit ke Jurnal Sinta 3 dan menunggu review.', 'created_at' => $now, 'updated_at' => $now
        ]);

        // Proposal 11: Laporan Kemajuan SELESAI (Approved, Tahun Lalu)
        DB::table('penelitian_laporan_kemajuan')->insert([
            'id_lapkemajuan' => 3, 'id_proposal' => 11, 'tahun_ke' => 1,
            'ringkasan' => 'Evaluasi Horizon Mobile menggunakan EUCS diselesaikan sesuai jadwal, draft luaran dipersiapkan untuk publikasi jurnal.',
            'keyword' => 'EUCS, Horizon Mobile, User Satisfaction',
            'persentase_dana_terserap' => 70.00, 'status' => 'SELESAI', 'tanggal_submit' => $now->copy()->subMonths(10),
            'created_at' => $now->copy()->subMonths(11), 'updated_at' => $now->copy()->subMonths(10)
        ]);

        // ============================================================
        // 13. LAPORAN AKHIR
        // ============================================================
        // Proposal 11: Laporan Akhir SELESAI
        DB::table('penelitian_laporan_akhir')->insert([
            'id_lapakhir' => 1, 'id_proposal' => 11, 'tahun_ke' => 1,
            'ringkasan' => 'Penelitian telah berhasil menganalisis kepuasan pengguna Horizon Mobile dengan kerangka EUCS. Dimensi format dan isi merupakan faktor penentu kepuasan mahasiswa. Rekomendasi perbaikan sistem telah diserahkan ke bagian IT.',
            'keyword' => 'EUCS, Horizon Mobile, Kepuasan Pengguna, Rekomendasi IT',
            'persentase_dana_terserap' => 100.00, 'file_substansi' => 'uploads/laporan_akhir/substansi_akhir_11.pdf',
            'file_poster' => 'uploads/laporan_akhir/poster_11.jpg', 'url_video_profile' => 'https://youtube.com/watch?v=dummyvideo11',
            'status' => 'SELESAI', 'tanggal_submit' => $now->copy()->subMonths(6),
            'created_at' => $now->copy()->subMonths(6), 'updated_at' => $now->copy()->subMonths(5)
        ]);
        DB::table('lapakhir_bukti_pengeluaran')->insert([
            [
                'id_lapakhir' => 1, 'deskripsi' => 'Pengolahan data kuesioner SPSS & Lisrel', 'jumlah' => 4000000,
                'tanggal' => '2024-07-10', 'file_path' => 'uploads/pengeluaran/akhir_spss_11.pdf', 'created_at' => $now
            ],
            [
                'id_lapakhir' => 1, 'deskripsi' => 'Biaya publikasi artikel di Jurnal Terakreditasi Sinta 2', 'jumlah' => 6000000,
                'tanggal' => '2024-08-15', 'file_path' => 'uploads/pengeluaran/akhir_jurnal_11.pdf', 'created_at' => $now
            ]
        ]);
        DB::table('lapakhir_luaran_wajib')->insert([
            'id_lapakhir' => 1, 'status_artikel' => 'PUBLISHED', 'status_penulis' => 'Penulis Pertama',
            'nama_jurnal' => 'Jurnal Edukasi dan Teknologi Informasi', 'eissn' => '2715-0012', 'lembaga_indeks' => 'Sinta 2',
            'url_jurnal' => 'http://jeti.org/index.php/jeti', 'judul_artikel' => 'Evaluasi Kepuasan Mahasiswa Terhadap Aplikasi Horizon Mobile Menggunakan Model EUCS',
            'file_dokumen' => 'uploads/luaran/akhir_artikel_11.pdf', 'file_naskah' => 'uploads/luaran/akhir_naskah_11.pdf', 'file_bukti_submit' => 'uploads/luaran/akhir_bukti_11.pdf',
            'keterangan' => 'Artikel telah terbit di Volume 6 Nomor 2 Tahun 2024.', 'created_at' => $now, 'updated_at' => $now
        ]);

        // Proposal 12: Laporan Akhir SELESAI
        DB::table('penelitian_laporan_akhir')->insert([
            'id_lapakhir' => 2, 'id_proposal' => 12, 'tahun_ke' => 1,
            'ringkasan' => 'Rancang bangun sistem kandang sapi pintar dengan SMS Gateway selesai dirakit dan diuji coba pada peternak sapi lokal. Sistem dapat mendeteksi penyusup dan secara otomatis mengirim pesan SMS ke peternak.',
            'keyword' => 'Kandang Sapi Pintar, SMS Gateway, Keamanan Sensor',
            'persentase_dana_terserap' => 100.00, 'file_substansi' => 'uploads/laporan_akhir/substansi_akhir_12.pdf',
            'file_poster' => 'uploads/laporan_akhir/poster_12.jpg', 'url_video_profile' => 'https://youtube.com/watch?v=dummyvideo12',
            'status' => 'SELESAI', 'tanggal_submit' => $now->copy()->subMonths(4),
            'created_at' => $now->copy()->subMonths(4), 'updated_at' => $now->copy()->subMonths(3)
        ]);

        // ============================================================
        // 14. DANAN PENCAIRAN DANA
        // ============================================================
        $danaPencairan = [
            [
                'id_pencairan' => 1, 'id_proposal' => 9, 'termin' => 1, 'jumlah' => 10500000,
                'tanggal' => '2025-04-10', 'id_operator' => 2, 'keterangan' => 'Pencairan termin 1 (70%) hibah penelitian internal 2025.',
                'file_bukti' => 'uploads/pencairan/bukti_cair_9_1.pdf', 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_pencairan' => 2, 'id_proposal' => 10, 'termin' => 1, 'jumlah' => 17500000,
                'tanggal' => '2025-04-10', 'id_operator' => 2, 'keterangan' => 'Pencairan termin 1 (70%) hibah penelitian internal 2025.',
                'file_bukti' => 'uploads/pencairan/bukti_cair_10_1.pdf', 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_pencairan' => 3, 'id_proposal' => 10, 'termin' => 2, 'jumlah' => 7500000,
                'tanggal' => '2025-05-20', 'id_operator' => 2, 'keterangan' => 'Pencairan termin 2 (30%) setelah Laporan Kemajuan disetujui.',
                'file_bukti' => 'uploads/pencairan/bukti_cair_10_2.pdf', 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'id_pencairan' => 4, 'id_proposal' => 11, 'termin' => 1, 'jumlah' => 700000,
                'tanggal' => '2024-04-15', 'id_operator' => 2, 'keterangan' => 'Pencairan termin 1.',
                'file_bukti' => 'uploads/pencairan/bukti_cair_11_1.pdf', 'created_at' => $now->copy()->subYears(1), 'updated_at' => $now->copy()->subYears(1)
            ],
            [
                'id_pencairan' => 5, 'id_proposal' => 11, 'termin' => 2, 'jumlah' => 300000,
                'tanggal' => '2024-09-10', 'id_operator' => 2, 'keterangan' => 'Pencairan termin 2.',
                'file_bukti' => 'uploads/pencairan/bukti_cair_11_2.pdf', 'created_at' => $now->copy()->subYears(1), 'updated_at' => $now->copy()->subYears(1)
            ],
            [
                'id_pencairan' => 6, 'id_proposal' => 14, 'termin' => 1, 'jumlah' => 8400000,
                'tanggal' => '2025-04-12', 'id_operator' => 2, 'keterangan' => 'Pencairan termin 1 (70%) hibah pengabdian internal 2025.',
                'file_bukti' => 'uploads/pencairan/bukti_cair_14_1.pdf', 'created_at' => $now, 'updated_at' => $now
            ]
        ];

        foreach ($danaPencairan as $cair) {
            DB::table('dana_pencairan')->insert($cair);
        }

        // ============================================================
        // 15. NOTIFIKASI
        // ============================================================
        $notifikasis = [
            [
                'id_pengguna' => 3, 'judul' => 'Proposal Mulai Direview',
                'isi' => 'Proposal usulan Anda berjudul \'Optimasi Penjadwalan Mata Kuliah...\' kini sedang dalam proses penilaian oleh Reviewer.',
                'is_read' => 1, 'url' => '#', 'created_at' => $now->copy()->subDays(30), 'updated_at' => $now->copy()->subDays(30)
            ],
            [
                'id_pengguna' => 3, 'judul' => 'Usulan Proposal Disetujui (Didanai)!',
                'isi' => 'Selamat! Proposal usulan Anda berjudul \'Optimasi Penjadwalan Mata Kuliah...\' telah DISETUJUI oleh LPPM untuk didanai.',
                'is_read' => 0, 'url' => '#', 'created_at' => $now->copy()->subDays(25), 'updated_at' => $now->copy()->subDays(25)
            ],
            [
                'id_pengguna' => 4, 'judul' => 'Dana Hibah Termin 1 Cair',
                'isi' => 'Dana termin pertama sebesar Rp 17.500.000 untuk proposal Pemetaan Banjir Anda telah ditransfer.',
                'is_read' => 1, 'url' => '#', 'created_at' => $now->copy()->subDays(26), 'updated_at' => $now->copy()->subDays(26)
            ],
            [
                'id_pengguna' => 6, 'judul' => 'Penugasan Reviewer Baru',
                'isi' => 'Anda ditugaskan sebagai Reviewer untuk proposal berjudul \'Analisis Sentimen Opini Publik...\'. Batas review: 2025-03-10.',
                'is_read' => 0, 'url' => '#', 'created_at' => $now->copy()->subDays(10), 'updated_at' => $now->copy()->subDays(10)
            ]
        ];

        foreach ($notifikasis as $notif) {
            DB::table('notifikasi')->insert($notif);
        }

        // ============================================================
        // 16. CMS (BERITA, PENGUMUMAN, CAROUSEL, FITUR UNGGULAN)
        // ============================================================
        $berita = [
            [
                'judul' => 'Penerimaan Proposal Hibah Penelitian & Pengabdian Masyarakat Tahun Anggaran 2025/2026',
                'slug' => 'penerimaan-proposal-hibah-2025-2026',
                'konten' => '<p>LPPM Universitas Horizon membuka kesempatan bagi seluruh dosen tetap untuk mengajukan usulan proposal penelitian dan pengabdian masyarakat tahun anggaran 2025/2026. Usulan dibuka mulai 1 Januari s.d 31 Maret 2025 melalui sistem SIM LPPM.</p>',
                'thumbnail' => 'images/news/penerimaan_proposal.jpg',
                'is_publish' => 1, 'published_at' => '2025-01-01 08:00:00', 'created_by' => 1, 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'judul' => 'Universitas Horizon Raih Hibah Penelitian Nasional Kemendikbudristek 2024',
                'slug' => 'horizon-raih-hibah-kemendikbudristek-2024',
                'konten' => '<p>Kabar gembira datang dari LPPM Horizon. Tiga proposal dosen Horizon berhasil lolos dan mendapatkan pendanaan skema Penelitian Dosen Pemula (PDP) dari Direktorat Jenderal Pendidikan Tinggi Kemendikbudristek RI tahun anggaran 2024.</p>',
                'thumbnail' => 'images/news/hibah_nasional.jpg',
                'is_publish' => 1, 'published_at' => '2024-06-15 10:00:00', 'created_by' => 1, 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'judul' => 'Workshop Penulisan Jurnal Ilmiah Bereputasi Internasional (Scopus & WoS)',
                'slug' => 'workshop-penulisan-jurnal-internasional-2025',
                'konten' => '<p>Dalam rangka meningkatkan mutu luaran wajib penelitian dosen, LPPM menyelenggarakan workshop penulisan artikel ilmiah berkualitas internasional.</p>',
                'thumbnail' => 'images/news/workshop_jurnal.jpg',
                'is_publish' => 1, 'published_at' => '2025-05-12 09:00:00', 'created_by' => 1, 'created_at' => $now, 'updated_at' => $now
            ]
        ];

        foreach ($berita as $news) {
            DB::table('mst_berita')->insert($news);
        }

        $pengumuman = [
            [
                'nomor' => '001/PENG/LPPM/I/2025',
                'judul' => 'Panduan dan Template Usulan Proposal Penelitian & PKM Horizon 2025',
                'slug' => 'panduan-dan-template-proposal-2025',
                'konten' => '<p>Diberitahukan kepada seluruh dosen pengusul, format penulisan proposal wajib mengikuti buku panduan SIM LPPM Horizon Edisi 2025. File template substansi dapat diunduh pada lampiran berikut.</p>',
                'file_lampiran' => 'uploads/announcements/Panduan_SIM_LPPM_2025.pdf',
                'is_publish' => 1, 'published_at' => '2025-01-02 08:30:00', 'created_by' => 1, 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'nomor' => '005/PENG/LPPM/IV/2025',
                'judul' => 'Pengumuman Pemenang Pendanaan Hibah Internal Horizon Tahun Anggaran 2025/2026',
                'slug' => 'pengumuman-pemenang-hibah-internal-2025-2026',
                'konten' => '<p>Selamat kepada para pengusul yang proposalnya dinyatakan DISETUJUI / DIDANAI oleh LPPM Horizon.</p>',
                'file_lampiran' => 'uploads/announcements/SK_Pemenang_Hibah_2025.pdf',
                'is_publish' => 1, 'published_at' => '2025-04-05 13:00:00', 'created_by' => 1, 'created_at' => $now, 'updated_at' => $now
            ]
        ];

        foreach ($pengumuman as $peng) {
            DB::table('mst_pengumuman')->insert($peng);
        }

        $carousels = [
            [
                'title' => 'Portal Riset & Pengabdian Masyarakat',
                'subtitle' => 'SIM LPPM Universitas Horizon mengintegrasikan seluruh alur usulan hibah, logbook, hingga laporan akhir dalam satu pintu terintegrasi.',
                'image_path' => 'images/carousel/carousel_1.jpg',
                'button_text' => 'Pelajari Panduan', 'button_link' => '/pengumuman/panduan-dan-template-proposal-2025',
                'urutan' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'title' => 'Membangun Inovasi dari Kampus untuk Masyarakat',
                'subtitle' => 'Kami mendukung penuh dosen dan mahasiswa untuk berkolaborasi menghasilkan riset terapan yang berdaya guna bagi industri dan masyarakat luas.',
                'image_path' => 'images/carousel/carousel_2.jpg',
                'button_text' => 'Lihat Berita', 'button_link' => '/berita',
                'urutan' => 2, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now
            ]
        ];

        foreach ($carousels as $slide) {
            DB::table('mst_landing_carousel')->insert($slide);
        }

        $fitur = [
            [
                'icon' => 'bi-file-earmark-text',
                'title' => 'Pengajuan Proposal Online',
                'description' => 'Unggah proposal substansi, RAB, anggota tim, serta dokumen mitra dengan formulir digital yang mudah digunakan.',
                'urutan' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'icon' => 'bi-people',
                'title' => 'Double-Blind Reviewer',
                'description' => 'Penilaian terkomputerisasi secara anonim oleh Reviewer internal maupun eksternal untuk menjamin objektivitas hibah.',
                'urutan' => 2, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'icon' => 'bi-journal-check',
                'title' => 'Buku Catatan Harian (Logbook)',
                'description' => 'Catat kegiatan harian penelitian secara real-time lengkap dengan bukti berkas dan persentase ketercapaian target.',
                'urutan' => 3, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'icon' => 'bi-wallet2',
                'title' => 'Monitoring Dana & Pencairan',
                'description' => 'Pantau dana disetujui, tanggal pencairan termin, serapan anggaran, serta laporkan bukti kuitansi belanja secara transparan.',
                'urutan' => 4, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now
            ]
        ];

        foreach ($fitur as $fit) {
            DB::table('mst_fitur_unggulan')->insert($fit);
        }

        // ============================================================
        // 17. MASTER DOKUMEN (TEMPLATE / PANDUAN)
        // ============================================================
        $masterDokumen = [
            [
                'nama_dokumen' => 'Buku Panduan Penulisan Proposal Penelitian Horizon Edisi 2025',
                'keterangan' => 'Panduan wajib bagi dosen pengusul dana hibah penelitian internal.',
                'file_path' => 'uploads/templates/panduan_penelitian_2025.pdf',
                'kategori' => 'PANDUAN', 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'nama_dokumen' => 'Buku Panduan Usulan Pengabdian Masyarakat Horizon Edisi 2025',
                'keterangan' => 'Panduan wajib bagi dosen pengusul dana hibah PKM internal.',
                'file_path' => 'uploads/templates/panduan_pkm_2025.pdf',
                'kategori' => 'PANDUAN', 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'nama_dokumen' => 'Format Template Dokumen Substansi Penelitian Word',
                'keterangan' => 'File MS Word (.docx) template outline substansi penelitian.',
                'file_path' => 'uploads/templates/template_substansi_penelitian.docx',
                'kategori' => 'TEMPLATE', 'created_at' => $now, 'updated_at' => $now
            ],
            [
                'nama_dokumen' => 'Format Template Dokumen Substansi Pengabdian Word',
                'keterangan' => 'File MS Word (.docx) template outline substansi PKM.',
                'file_path' => 'uploads/templates/template_substansi_pkm.docx',
                'kategori' => 'TEMPLATE', 'created_at' => $now, 'updated_at' => $now
            ]
        ];

        foreach ($masterDokumen as $doc) {
            DB::table('master_dokumen')->insert($doc);
        }
    }
}
