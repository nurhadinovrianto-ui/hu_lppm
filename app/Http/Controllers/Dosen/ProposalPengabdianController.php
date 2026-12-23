<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\ProposalPenelitian;
use App\Models\Skema;
use App\Models\TahunAnggaran;
use App\Models\BidangFokus;
use App\Models\RumpunIlmu;
use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProposalPengabdianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        if (!$user->id_dosen) {
            return redirect()->route('dashboard')->with('error', 'Akun Anda tidak terhubung dengan data Dosen. Silakan hubungi Administrator.');
        }

        $id_dosen = $user->id_dosen;

        $query = ProposalPenelitian::with(['skema', 'tahunAnggaran'])
            ->where(function ($q) use ($id_dosen) {
                $q->where('id_ketua', $id_dosen)
                  ->orWhereHas('anggotaDosen', function ($q2) use ($id_dosen) {
                      $q2->where('id_dosen', $id_dosen);
                  });
            })
            ->whereHas('skema', function ($q) {
                $q->where('jenis_skema', 'PENGABDIAN');
            });

        // Filters
        if ($request->search) {
            $query->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('kode_proposal', 'like', '%' . $request->search . '%');
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->id_tahun) {
            $query->where('id_tahun', $request->id_tahun);
        }

        $proposals = $query->orderBy('created_at', 'desc')->paginate(10);
        $tahuns = TahunAnggaran::orderBy('tahun', 'desc')->get();

        return view('dosen.pengabdian.usulan.index', compact('proposals', 'tahuns'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        $dosen = $user->dosen;

        // Validasi SINTA (Dinonaktifkan sementara sesuai permintaan)
        /*
        if (empty($dosen->sinta_id) || empty($dosen->h_index)) {
            return redirect()->route('dosen.pengabdian.usulan.index')
                             ->with('error', 'Tidak dapat membuat usulan. Harap lengkapi SINTA ID dan H-Index pada profil Anda terlebih dahulu.');
        }
        */

        // Ambil data referensi
        $skemas = Skema::where('is_aktif', true)->where('jenis_skema', 'PENGABDIAN')->orderBy('nama_skema')->get();
        $tahuns = TahunAnggaran::where('is_aktif', true)->orderBy('tahun', 'desc')->get();
        $bidangFokus = BidangFokus::where('is_aktif', true)->orderBy('nama_bidang')->get();
        $rumpunIlmus = RumpunIlmu::whereNull('id_rumpun_induk')->with('subRumpun')->orderBy('nama_rumpun')->get();

        return view('dosen.pengabdian.usulan.create', compact('skemas', 'tahuns', 'bidangFokus', 'rumpunIlmus'));
    }

    /**
     * Store a newly created resource in storage (Step 1: Identitas)
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul'             => 'required|string|max:500',
            'id_skema'          => 'required|exists:mst_skema,id_skema',
            'id_tahun'          => 'required|exists:mst_tahun_anggaran,id_tahun',
            'id_bidang_fokus'   => 'required|exists:mst_bidang_fokus,id_bidang',
            'id_rumpun_ilmu'    => 'required|exists:mst_rumpun_ilmu,id_rumpun',
            'ruang_lingkup'     => 'required|in:LOKAL,NASIONAL,INTERNASIONAL',
            'tahun_usulan'      => 'required|integer',
            'tahun_pelaksanaan' => 'required|integer',
            'lama_kegiatan'     => 'required|integer|min:1|max:5',
        ]);

        $dosen = Auth::user()->dosen;

        $proposal = new ProposalPenelitian($request->all());
        $proposal->kode_proposal = 'P-'.date('Ymd').'-'.strtoupper(uniqid());
        $proposal->id_ketua = $dosen->id_dosen;
        $proposal->sinta_id_ketua = $dosen->sinta_id;
        $proposal->sinta_score_3yr_ketua = $dosen->sinta_score_3yr;
        $proposal->sinta_score_overall_ketua = $dosen->sinta_score_overall;
        $proposal->h_index_ketua = $dosen->h_index;
        $proposal->status = 'DRAFT';
        $proposal->save();

        return redirect()->route('dosen.pengabdian.usulan.edit', $proposal->id_proposal)
                         ->with('success', 'Identitas usulan PkM berhasil disimpan. Silakan lanjutkan pengisian formulir.');
    }

    /**
     * Show the form for editing the specified resource (Wizard/Tabs).
     */
    public function edit($id)
    {
        $proposal = ProposalPenelitian::with(['anggotaDosen.dosen', 'anggotaNonDosen', 'substansi', 'luaran', 'rab', 'dokumen'])
                                      ->whereHas('skema', function ($q) {
                                          $q->where('jenis_skema', 'PENGABDIAN');
                                      })
                                      ->findOrFail($id);

        // Ketua atau anggota boleh edit draft/revisi
        $isKetuaOrAnggota = $proposal->id_ketua == Auth::user()->id_dosen || $proposal->anggotaDosen()->where('id_dosen', Auth::user()->id_dosen)->exists();
        if (!$isKetuaOrAnggota) {
            abort(403, 'Anda bukan ketua atau anggota pengusul proposal ini.');
        }

        // Jika bukan draft, tidak bisa diedit
        if ($proposal->status != 'DRAFT' && $proposal->status != 'DIKEMBALIKAN') {
            return redirect()->route('dosen.pengabdian.usulan.index')
                             ->with('error', 'Proposal PkM sudah diajukan dan tidak dapat diubah.');
        }

        $skemas = Skema::where('is_aktif', true)->where('jenis_skema', 'PENGABDIAN')->orderBy('nama_skema')->get();
        $tahuns = TahunAnggaran::where('is_aktif', true)->orderBy('tahun', 'desc')->get();
        $bidangFokus = BidangFokus::where('is_aktif', true)->orderBy('nama_bidang')->get();
        $rumpunIlmus = RumpunIlmu::whereNull('id_rumpun_induk')->with('subRumpun')->orderBy('nama_rumpun')->get();

        $dosens = Dosen::where('is_aktif', true)->orderBy('nama_lengkap')->get();
        $mahasiswas = \App\Models\Mahasiswa::where('is_aktif', true)->orderBy('nama_lengkap')->get();

        return view('dosen.pengabdian.usulan.edit', compact('proposal', 'skemas', 'tahuns', 'bidangFokus', 'rumpunIlmus', 'dosens', 'mahasiswas'));
    }

    /**
     * Update identitas usulan (Tab 1)
     */
    public function update(Request $request, $id)
    {
        $proposal = ProposalPenelitian::whereHas('skema', function ($q) {
            $q->where('jenis_skema', 'PENGABDIAN');
        })->findOrFail($id);

        $isKetuaOrAnggota = $proposal->id_ketua == Auth::user()->id_dosen || $proposal->anggotaDosen()->where('id_dosen', Auth::user()->id_dosen)->exists();
        if (!$isKetuaOrAnggota) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'judul'             => 'required|string|max:500',
            'id_skema'          => 'required|exists:mst_skema,id_skema',
            'id_tahun'          => 'required|exists:mst_tahun_anggaran,id_tahun',
            'id_bidang_fokus'   => 'required|exists:mst_bidang_fokus,id_bidang',
            'id_rumpun_ilmu'    => 'required|exists:mst_rumpun_ilmu,id_rumpun',
            'ruang_lingkup'     => 'required|in:LOKAL,NASIONAL,INTERNASIONAL',
            'tahun_usulan'      => 'required|integer',
            'tahun_pelaksanaan' => 'required|integer',
            'lama_kegiatan'     => 'required|integer|min:1|max:5',
        ]);

        $proposal->update($request->all());

        return redirect()->back()->with('success', 'Identitas usulan berhasil diperbarui.');
    }

    /**
     * Display the specified resource (read-only)
     */
    public function show($id)
    {
        $proposal = ProposalPenelitian::with([
            'skema', 'tahunAnggaran', 'ketua',
            'anggotaDosen.dosen', 'anggotaNonDosen',
            'substansi', 'luaran', 'rab', 'dokumen'
        ])->whereHas('skema', function ($q) {
            $q->where('jenis_skema', 'PENGABDIAN');
        })->findOrFail($id);

        $user = Auth::user();
        $isKetuaOrAnggotaOrAdminOrOperator = in_array($user->role, ['ADMIN', 'OPERATOR']) ||($user->id_dosen && ($proposal->id_ketua == $user->id_dosen ||$proposal->anggotaDosen()->where('id_dosen', $user->id_dosen)->exists()));

        if (!$isKetuaOrAnggotaOrAdminOrOperator) {
            abort(403, 'Akses ditolak.');
        }

        return view('dosen.pengabdian.usulan.show', compact('proposal'));
    }

    /**
     * Remove the specified resource (only DRAFT)
     */
    public function destroy($id)
    {
        $proposal = ProposalPenelitian::whereHas('skema', function ($q) {
            $q->where('jenis_skema', 'PENGABDIAN');
        })->findOrFail($id);

        $isKetuaOrAnggota = $proposal->id_ketua == Auth::user()->id_dosen || $proposal->anggotaDosen()->where('id_dosen', Auth::user()->id_dosen)->exists();
        if (!$isKetuaOrAnggota) {
            abort(403, 'Akses ditolak.');
        }

        if ($proposal->status !== 'DRAFT') {
            return redirect()->route('dosen.pengabdian.usulan.index')
                ->with('error', 'Hanya proposal berstatus DRAFT yang dapat dihapus.');
        }

        // Hapus relasi sebelum menghapus parent untuk menghindari foreign key constraint error
        $proposal->anggotaDosen()->delete();
        $proposal->anggotaNonDosen()->delete();
        $proposal->rab()->delete();
        $proposal->luaran()->delete();
        $proposal->substansi()->delete();
        $proposal->kelompokRiset()->delete();
        $proposal->mitra()->delete();
        $proposal->dokumen()->delete();
        $proposal->pencairan()->delete();
        $proposal->danaDiusulkan()->delete();
        $proposal->laporanAkhir()->delete();
        $proposal->reviewerPenugasan()->delete();
        $proposal->logStatus()->delete();

        $proposal->delete();

        return redirect()->route('dosen.pengabdian.usulan.index')
            ->with('success', 'Proposal PkM berhasil dihapus.');
    }

    public function uploadDokumen(Request $request, $id)
    {
        $request->validate([
            'jenis_dokumen' => 'required|string',
            'file' => 'required|file|mimes:pdf|max:10240',
        ], [
            'jenis_dokumen.required' => 'Jenis dokumen wajib dipilih.',
            'file.required' => 'File wajib diunggah.',
            'file.mimes' => 'File harus berformat PDF.',
            'file.max' => 'Ukuran file maksimal 10 MB.',
        ]);

        $proposal = ProposalPenelitian::findOrFail($id);

        $jenisDokumen = [
            'FORM_JUDUL_PKM',
            'PROPOSAL_PKM',
            'LAPORAN_AKHIR_PKM',
            'BUKTI_PUBLIKASI',
            'FORM_REVIEW',
            'SURAT_KONTRAK',
            'SURAT_TUGAS',
            'FORM_MONEV',
        ];

        abort_unless(
            in_array($request->jenis_dokumen, $jenisDokumen),
            422,
            'Jenis dokumen tidak valid.'
        );

        DB::beginTransaction();

        try {
            $dokumenLama = $proposal->dokumen()
                ->where('jenis_dokumen', $request->jenis_dokumen)
                ->first();

            $path = $request->file('file')->store(
                'dokumen-pengabdian/' . $proposal->id,
                'public'
            );

            if ($dokumenLama) {
                if ($dokumenLama->file_path) {
                    Storage::disk('public')->delete($dokumenLama->file_path);
                }

                $dokumenLama->update([
                    'file_path' => $path,
                ]);
            } else {
                $proposal->dokumen()->create([
                    'jenis_dokumen' => $request->jenis_dokumen,
                    'file_path' => $path,
                ]);
            }

            DB::commit();

            return back()->with('success', 'Dokumen berhasil diunggah.');

        } catch (\Throwable $e) {
            DB::rollBack();

            if (isset($path)) {
                Storage::disk('public')->delete($path);
            }

            return back()->with('error', 'Gagal mengunggah dokumen: ' . $e->getMessage());
        }
    }

    public function hapusDokumen($id, $id_dokumen)
    {
        $proposal = ProposalPenelitian::findOrFail($id);
        $dokumen = $proposal->dokumen()
        ->where('id_dok_pendukung', $id_dokumen)
        ->firstOrFail();
        try {
            DB::beginTransaction();

            if ($dokumen->file_path) {
                Storage::disk('public')->delete($dokumen->file_path);
            }

            $dokumen->delete();

            DB::commit();

            return back()->with('success', 'Dokumen berhasil dihapus.');

        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal menghapus dokumen: ' . $e->getMessage());
        }
    }
}
