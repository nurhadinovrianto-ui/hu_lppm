<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProposalPenelitian;
use App\Models\Dosen;
use App\Models\ReviewerSK;
use App\Models\ReviewerPenugasan;
use App\Models\UnitKerja;
use Illuminate\Support\Facades\Auth;

class ProposalAdminController extends Controller
{
    public function index(Request $request)
    {
        $query    = ProposalPenelitian::with(['ketua', 'skema', 'tahunAnggaran', 'reviewerPenugasan.formPenilaian'])
            ->where('status', '!=', 'DRAFT');
        $fakultas = UnitKerja::where('jenis_unit', 'FAKULTAS')->orderBy('nama_unit')->get();
        $prodi    = unitKerja::where('jenis_unit', 'PRODI')->orderBy('nama_unit')->get();

        if ($request->id_fakultas) {
            $query->whereHas('ketua.unitKerja', function($q) use ($request) {
                $q->where('id_unit_induk', $request->id_fakultas);
            });
        }

        if ($request->id_prodi) {
            $query->whereHas('ketua.unitKerja', function($q) use ($request) {
                $q->where('id_unit', $request->id_prodi);
            });
        }

        // Search Filter
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('kode_proposal', 'like', '%' . $request->search . '%')
                  ->orWhereHas('ketua', function($q2) use ($request) {
                      $q2->where('nama_lengkap', 'like', '%' . $request->search . '%');
                  });
            });
        }

        // Status Filter
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Tahun Filter
        if ($request->id_tahun) {
            $query->where('id_tahun', $request->id_tahun);
        }

        // Skema Filter
        if ($request->id_skema) {
            $query->where('id_skema', $request->id_skema);
        }

        // Jenis Filter (Penelitian / Pengabdian)
        if ($request->jenis) {
            $query->whereHas('skema', function($q) use ($request) {
                $q->where('jenis_skema', $request->jenis);
            });
        }

        $proposals = $query->orderBy('tanggal_submit', 'desc')->paginate(15);

        // Additional data for filters
        $dosens = Dosen::where('is_aktif', true)->orderBy('nama_lengkap')->get();
        $tahuns = \App\Models\TahunAnggaran::orderBy('tahun', 'desc')->get();
        $skemas = \App\Models\Skema::orderBy('nama_skema')->get();

        return view('admin.penelitian.proposal.index', compact('proposals', 'dosens', 'tahuns', 'skemas','fakultas','prodi'));
    }

    public function sla(Request $request)
    {
        $query = ProposalPenelitian::with(['ketua', 'skema', 'logStatus', 'reviewerPenugasan.reviewer'])
            ->where('status', '!=', 'DRAFT');

        // Search Filter
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('kode_proposal', 'like', '%' . $request->search . '%')
                  ->orWhereHas('ketua', function($q2) use ($request) {
                      $q2->where('nama_lengkap', 'like', '%' . $request->search . '%');
                  });
            });
        }

        // Status Filter
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Jenis Filter (Penelitian / Pengabdian)
        if ($request->jenis) {
            $query->whereHas('skema', function($q) use ($request) {
                $q->where('jenis_skema', $request->jenis);
            });
        }

        $proposals = $query->orderBy('tanggal_submit', 'desc')->paginate(15);
        $skemas = \App\Models\Skema::orderBy('nama_skema')->get();

        return view('admin.penelitian.proposal.sla', compact('proposals', 'skemas'));
    }

    public function assignReviewer(Request $request, $id_proposal)
    {
        $request->validate([
            'id_reviewer' => 'required|exists:mst_dosen,id_dosen',
            'batas_review' => 'required|date|after_or_equal:today',
            'nomor_sk' => 'required|string|max:100',
            'tanggal_sk' => 'required|date',
            'judul_sk' => 'required|string|max:300',
            'file_sk' => 'required|file|mimes:pdf|max:5120'
        ]);

        $proposal = ProposalPenelitian::findOrFail($id_proposal);

        // Pastikan tidak assign ketua pengusul sebagai reviewer
        if ($proposal->id_ketua == $request->id_reviewer) {
            return back()->with('error', 'Ketua Pengusul tidak dapat menjadi Reviewer untuk proposalnya sendiri.');
        }

        // Cek duplikasi penugasan
        if (ReviewerPenugasan::where('id_proposal', $id_proposal)->where('id_reviewer', $request->id_reviewer)->exists()) {
            return back()->with('error', 'Dosen tersebut sudah ditugaskan sebagai Reviewer untuk proposal ini.');
        }

        // Simpan File SK
        $skPath = null;
        if ($request->hasFile('file_sk')) {
            $file = $request->file('file_sk');
            $filename = 'SK_REV_' . time() . '.' . $file->getClientOriginalExtension();
            $skPath = $file->storeAs('sk_reviewer', $filename, 'public');
        }

        // Create SK Record
        $sk = ReviewerSK::create([
            'nomor_sk' => $request->nomor_sk,
            'judul_sk' => $request->judul_sk,
            'tanggal_sk' => $request->tanggal_sk,
            'file_sk_path' => $skPath,
            'id_tahun' => $proposal->id_tahun,
            'id_operator' => Auth::user()->id_pengguna,
            'keterangan' => 'Penugasan Reviewer'
        ]);

        ReviewerPenugasan::create([
            'id_proposal' => $id_proposal,
            'id_reviewer' => $request->id_reviewer,
            'id_sk' => $sk->id_sk,
            'id_operator' => Auth::user()->id_pengguna,
            'tanggal_tugas' => now(),
            'batas_review' => $request->batas_review,
            'status' => 'BELUM',
            'notif_terkirim' => true
        ]);

        // Kirim Notifikasi ke Reviewer
        $reviewerUser = \App\Models\Pengguna::where('id_dosen', $request->id_reviewer)->first();
        if ($reviewerUser) {
            \App\Models\Notifikasi::create([
                'id_pengguna' => $reviewerUser->id_pengguna,
                'judul' => 'Penugasan Reviewer Baru',
                'isi' => "Anda telah ditugaskan sebagai Reviewer untuk usulan proposal berjudul '" . \Illuminate\Support\Str::limit($proposal->judul, 60) . "'. Batas waktu review: " . \Carbon\Carbon::parse($request->batas_review)->format('d M Y') . ".",
                'is_read' => false,
                'url' => route('reviewer.penelitian.penugasan.index')
            ]);
        }

        // Update status proposal menjadi DIREVIEW jika masih DIAJUKAN
        if ($proposal->status == 'DIAJUKAN') {
            $proposal->status = 'DIREVIEW';
            $proposal->save();
        }

        return back()->with('success', 'Reviewer berhasil ditugaskan beserta SK Penugasan.');
    }

    public function setStatus(Request $request, $id_proposal)
    {
        $request->validate([
            'status_penetapan' => 'required|in:DISETUJUI,DITOLAK,DIKEMBALIKAN',
            'keterangan_status' => 'nullable|string',
            'file_sk_pengumuman' => 'nullable|file|mimes:pdf|max:5120'
        ]);

        $proposal = ProposalPenelitian::findOrFail($id_proposal);

        if ($request->status_penetapan == 'DISETUJUI') {
            $request->validate(['file_sk_pengumuman' => 'required|file|mimes:pdf|max:5120']);

            if ($request->hasFile('file_sk_pengumuman')) {
                $file = $request->file('file_sk_pengumuman');
                $filename = 'SK_PENGUMUMAN_' . $id_proposal . '_' . time() . '.' . $file->getClientOriginalExtension();
                $proposal->sk_path = $file->storeAs('sk_pengumuman', $filename, 'public');
            }
            $proposal->tanggal_didanai = now();
        }

        $proposal->status = $request->status_penetapan;
        $proposal->keterangan_status = $request->keterangan_status;
        $proposal->save();

        $statusLabel = $request->status_penetapan;
        if($statusLabel == 'DIKEMBALIKAN') $statusLabel = 'DIKEMBALIKAN (REVISI)';

        return back()->with('success', 'Status proposal berhasil ditetapkan menjadi ' . $statusLabel);
    }

    public function editReview($id_penugasan)
    {
        $penugasan = ReviewerPenugasan::with([
            'proposal.ketua',
            'proposal.skema',
            'proposal.substansi',
            'proposal.rab',
            'proposal.luaran',
            'reviewer'
        ])->findOrFail($id_penugasan);

        $penilaian = \App\Models\ReviewerFormPenilaian::where('id_penugasan', $id_penugasan)->first();

        return view('admin.penelitian.proposal.edit_review', compact('penugasan', 'penilaian'));
    }

    public function updateReview(Request $request, $id_penugasan)
    {
        $request->validate([
            'kebaruan_kontribusi_ilmiah' => 'required|integer|min:0|max:10',
            'kesesuaian_roadmap_prodi' => 'required|integer|min:0|max:10',
            'rumusan_masalah_tujuan' => 'required|integer|min:0|max:10',
            'tinjauan_pustaka_state_of_art' => 'required|integer|min:0|max:10',
            'metode_penelitian' => 'required|integer|min:0|max:10',
            'kelayakan' => 'required|integer|min:0|max:10',
            'luaran_penelitian' => 'required|integer|min:0|max:10',
            'rab' => 'required|integer|min:0|max:10',
            'dampak_penelitian' => 'required|integer|min:0|max:10',
            'rekomendasi' => 'required|in:DISETUJUI,REVISI,DITOLAK',
            'note_reviewer' => 'required|string|max:1000'
        ]);

        $totalSkor = $request->kebaruan_kontribusi_ilmiah +
                     $request->kesesuaian_roadmap_prodi +
                     $request->rumusan_masalah_tujuan +
                     $request->tinjauan_pustaka_state_of_art +
                     $request->metode_penelitian +
                     $request->kelayakan +
                     $request->luaran_penelitian +
                     $request->rab +
                     $request->dampak_penelitian;

        \App\Models\ReviewerFormPenilaian::updateOrCreate(
            ['id_penugasan' => $id_penugasan],
            [
                'kebaruan_kontribusi_ilmiah' => $request->kebaruan_kontribusi_ilmiah,
                'kesesuaian_roadmap_prodi' => $request->kesesuaian_roadmap_prodi,
                'rumusan_masalah_tujuan' => $request->rumusan_masalah_tujuan,
                'tinjauan_pustaka_state_of_art' => $request->tinjauan_pustaka_state_of_art,
                'metode_penelitian' => $request->metode_penelitian,
                'kelayakan' => $request->kelayakan,
                'luaran_penelitian' => $request->luaran_penelitian,
                'rab' => $request->rab,
                'dampak_penelitian' => $request->dampak_penelitian,
                'rekomendasi' => $request->rekomendasi,
                'note_reviewer' => $request->note_reviewer,
                'total_skor' => $totalSkor,
                'tanggal_review' => now()
            ]
        );

        $penugasan = ReviewerPenugasan::findOrFail($id_penugasan);
        $penugasan->status = 'SELESAI';
        $penugasan->save();

        return redirect()->route('admin.penelitian.proposal.index')->with('success', 'Hasil penilaian berhasil diperbarui oleh Admin.');
    }

    public function resetStatus(Request $request, $id_proposal)
    {
        $proposal = ProposalPenelitian::findOrFail($id_proposal);

        // Reset status proposal ke DIREVIEW
        $proposal->status = 'DIREVIEW';
        $proposal->keterangan_status = 'Status proposal di-reset oleh Admin/Operator untuk dinilai kembali.';
        $proposal->sk_path = null;
        $proposal->tanggal_didanai = null;
        $proposal->save();

        // Ambil penugasan reviewer terkait
        $penugasans = ReviewerPenugasan::where('id_proposal', $id_proposal)->get();
        foreach ($penugasans as $penugasan) {
            // Set status penugasan kembali ke BELUM
            $penugasan->status = 'BELUM';
            $penugasan->save();

            // Hapus form penilaian reviewer jika ada
            if ($penugasan->formPenilaian) {
                $penugasan->formPenilaian->delete();
            }
        }

        return back()->with('success', 'Status proposal berhasil di-reset menjadi DIREVIEW dan form penilaian dikosongkan.');
    }
}

