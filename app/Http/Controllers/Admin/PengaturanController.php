<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengaturanController extends Controller
{
    public function index()
    {
        $pengaturan = Pengaturan::first();
        return view('admin.pengaturan.index', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama_aplikasi' => 'required|string|max:100',
            'nama_institusi' => 'required|string|max:200',
            'email_kontak' => 'nullable|email|max:150',
            'no_telp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'logo_aplikasi' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'favicon' => 'nullable|image|mimes:ico,png,jpg,svg|max:1024',
            'versi_aplikasi' => 'nullable|string|max:20',
            'footer_text' => 'nullable|string',
            'warna_primer' => 'required|string|max:20',
            'warna_sekunder' => 'required|string|max:20',
            'warna_aksen' => 'required|string|max:20',
            'warna_sidebar' => 'required|string|max:20',
            'mail_host' => 'nullable|string|max:150',
            'mail_port' => 'nullable|integer|min:1|max:65535',
            'mail_username' => 'nullable|string|max:150',
            'mail_password' => 'nullable|string|max:255',
            'mail_encryption' => 'nullable|string|max:20',
            'mail_from_address' => 'nullable|email|max:150',
            'mail_from_name' => 'nullable|string|max:150',
        ]);

        $pengaturan = Pengaturan::first();
        $data = $request->except(['logo_aplikasi', 'favicon']);

        if ($request->hasFile('logo_aplikasi')) {
            if ($pengaturan->logo_aplikasi) {
                Storage::disk('public')->delete($pengaturan->logo_aplikasi);
            }
            $data['logo_aplikasi'] = $request->file('logo_aplikasi')->store('pengaturan', 'public');
        }

        if ($request->hasFile('favicon')) {
            if ($pengaturan->favicon) {
                Storage::disk('public')->delete($pengaturan->favicon);
            }
            $data['favicon'] = $request->file('favicon')->store('pengaturan', 'public');
        }

        $pengaturan->update($data);

        return redirect()->back()->with('success', 'Pengaturan aplikasi berhasil diperbarui.');
    }

    public function clearData(Request $request)
    {
        $request->validate([
            'konfirmasi_reset' => 'required|accepted',
        ]);

        $clearMaster = $request->has('clear_master');

        try {
            \DB::statement('SET FOREIGN_KEY_CHECKS=0;');

            // 1. Hapus Data Transaksi
            $transactionalTables = [
                'stored_files', 'lapakhir_luaran_wajib', 'lapakhir_bukti_pengeluaran', 'penelitian_laporan_akhir',
                'lapkem_luaran_wajib', 'lapkem_bukti_pengeluaran', 'penelitian_laporan_kemajuan',
                'penelitian_catatan_harian_berkas', 'penelitian_catatan_harian', 'notifikasi',
                'penelitian_log_status', 'reviewer_form_penilaian', 'reviewer_identitas_proposal',
                'reviewer_penugasan', 'reviewer_sk', 'penelitian_mitra', 'penelitian_dokumen_pendukung',
                'penelitian_substansi', 'penelitian_kelompok_luaran', 'penelitian_kelompok_riset',
                'penelitian_anggota_non_dosen', 'penelitian_anggota_dosen', 'penelitian_rab',
                'penelitian_dana_diusulkan', 'dana_pencairan', 'penelitian_proposal'
            ];

            foreach ($transactionalTables as $table) {
                \DB::table($table)->truncate();
            }

            // 2. Hapus Data Master Tambahan jika dipilih
            if ($clearMaster) {
                \DB::table('master_dokumen')->truncate();
                \DB::table('mst_mahasiswa')->truncate();
                \DB::table('mst_berita')->truncate();
                \DB::table('mst_pengumuman')->truncate();
                \DB::table('mst_landing_carousel')->truncate();
                \DB::table('mst_fitur_unggulan')->truncate();

                // Hapus Dosen selain dosen utama (id_dosen > 3)
                \DB::table('mst_dosen')->where('id_dosen', '>', 3)->delete();

                // Hapus Pengguna selain admin/operator utama (id_pengguna > 5) dan tidak menghapus diri sendiri
                $currentUserId = auth()->id();
                \DB::table('mst_pengguna')
                    ->where('id_pengguna', '>', 5)
                    ->where('id_pengguna', '!=', $currentUserId)
                    ->delete();
            }

            \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            return redirect()->back()->with('success', 'Data aplikasi berhasil dikosongkan.');
        } catch (\Exception $e) {
            \DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengosongkan data: ' . $e->getMessage());
        }
    }
}
