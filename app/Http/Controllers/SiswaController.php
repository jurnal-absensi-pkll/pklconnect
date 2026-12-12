<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    public function dashboard()
    {
         $siswa = DB::table('siswa')
        ->where('user_id', Auth::id())
        ->first();

    abort_if(!$siswa, 404, 'Data siswa tidak ditemukan.');

    $totalBelumDibaca = DB::table('notifikasi')
        ->where('user_id', Auth::id())
        ->where('dibaca', false)
        ->count();

    return view('siswa.dashboard', compact(
        'siswa',
        'totalBelumDibaca'
    ));
    }

    public function absensi()
    {
        $siswa = DB::table('siswa')
            ->where('user_id', Auth::id())
            ->first();

        abort_if(!$siswa, 404, 'Data siswa tidak ditemukan.');

        $absensiHariIni = DB::table('absensi')
            ->where('siswa_id', $siswa->id)
            ->whereDate('tanggal', now()->toDateString())
            ->first();

        $riwayat = DB::table('absensi')
            ->where('siswa_id', $siswa->id)
            ->orderByDesc('tanggal')
            ->limit(10)
            ->get();

        return view('siswa.absensi', compact(
            'siswa',
            'absensiHariIni',
            'riwayat'
        ));
    }

    public function masuk(Request $request)
    {
        $siswa = DB::table('siswa')
            ->where('user_id', Auth::id())
            ->first();

        abort_if(!$siswa, 404, 'Data siswa tidak ditemukan.');

        $sudahAbsen = DB::table('absensi')
            ->where('siswa_id', $siswa->id)
            ->whereDate('tanggal', now()->toDateString())
            ->exists();

        if ($sudahAbsen) {
            return back()->with('error', 'Kamu sudah melakukan absensi hari ini.');
        }

        DB::table('absensi')->insert([
            'siswa_id' => $siswa->id,
            'tanggal' => now()->toDateString(),
            'jam_masuk' => now()->format('H:i:s'),
            'status' => 'hadir',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Check-in berhasil dicatat.');
    }

    public function pulang(Request $request)
    {
        $siswa = DB::table('siswa')
            ->where('user_id', Auth::id())
            ->first();

        abort_if(!$siswa, 404, 'Data siswa tidak ditemukan.');

        $absensi = DB::table('absensi')
            ->where('siswa_id', $siswa->id)
            ->whereDate('tanggal', now()->toDateString())
            ->first();

        if (!$absensi || !$absensi->jam_masuk) {
            return back()->with('error', 'Kamu harus check-in terlebih dahulu.');
        }

        if ($absensi->jam_pulang) {
            return back()->with('error', 'Kamu sudah melakukan check-out hari ini.');
        }

        DB::table('absensi')
            ->where('id', $absensi->id)
            ->update([
                'jam_pulang' => now()->format('H:i:s'),
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Check-out berhasil dicatat.');
    }

    public function jurnal()
    {
        $siswa = DB::table('siswa')
            ->where('user_id', Auth::id())
            ->first();

        abort_if(!$siswa, 404, 'Data siswa tidak ditemukan.');

        $jurnalHariIni = DB::table('jurnal')
            ->where('siswa_id', $siswa->id)
            ->whereDate('tanggal', now()->toDateString())
            ->first();

        return view('siswa.jurnal', compact(
            'siswa',
            'jurnalHariIni'
        ));
    }

    public function simpanJurnal(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'judul' => 'required|string|max:255',
            'kegiatan' => 'required|string',
            'hasil' => 'required|string',
            'dokumentasi' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $siswa = DB::table('siswa')
            ->where('user_id', Auth::id())
            ->first();

        abort_if(!$siswa, 404, 'Data siswa tidak ditemukan.');

        $jurnalAda = DB::table('jurnal')
            ->where('siswa_id', $siswa->id)
            ->whereDate('tanggal', $request->tanggal)
            ->exists();

        if ($jurnalAda) {
            return back()->with('error', 'Jurnal untuk tanggal tersebut sudah dibuat.');
        }

        $namaDokumentasi = null;

        if ($request->hasFile('dokumentasi')) {
            $namaDokumentasi = $request->file('dokumentasi')
                ->store('dokumentasi-jurnal', 'public');
        }

        DB::table('jurnal')->insert([
            'siswa_id' => $siswa->id,
            'tanggal' => $request->tanggal,
            'judul' => $request->judul,
            'kegiatan' => $request->kegiatan,
            'hasil' => $request->hasil,
            'dokumentasi' => $namaDokumentasi,
            'status' => 'dikirim',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('siswa.jurnal')
            ->with('success', 'Jurnal berhasil dikirim.');
    }

    public function riwayatJurnal(Request $request)
    {
        $siswa = DB::table('siswa')
            ->where('user_id', Auth::id())
            ->first();

        abort_if(!$siswa, 404, 'Data siswa tidak ditemukan.');

        $filter = $request->query('status', 'semua');

        $query = DB::table('jurnal')
            ->where('siswa_id', $siswa->id)
            ->select('jurnal.*')
            ->addSelect([
                'catatan_terbaru' => DB::table('verifikasi_jurnal')
                    ->select('catatan')
                    ->whereColumn('jurnal_id', 'jurnal.id')
                    ->whereNotNull('catatan')
                    ->orderByDesc('created_at')
                    ->limit(1),

                'waktu_verifikasi' => DB::table('verifikasi_jurnal')
                    ->select('created_at')
                    ->whereColumn('jurnal_id', 'jurnal.id')
                    ->orderByDesc('created_at')
                    ->limit(1),
            ]);

        if ($filter === 'disetujui') {
            $query->where('status', 'disetujui');
        } elseif ($filter === 'menunggu') {
            $query->whereIn('status', ['dikirim', 'menunggu_guru']);
        } elseif ($filter === 'revisi') {
            $query->whereIn('status', ['revisi_dudi', 'revisi_guru']);
        }

        $jurnal = $query->orderByDesc('tanggal')
            ->paginate(10)
            ->withQueryString();

        $totalJurnal = DB::table('jurnal')
            ->where('siswa_id', $siswa->id)
            ->count();

        $totalDisetujui = DB::table('jurnal')
            ->where('siswa_id', $siswa->id)
            ->where('status', 'disetujui')
            ->count();

        $totalMenunggu = DB::table('jurnal')
            ->where('siswa_id', $siswa->id)
            ->whereIn('status', ['dikirim', 'menunggu_guru'])
            ->count();

        $totalRevisi = DB::table('jurnal')
            ->where('siswa_id', $siswa->id)
            ->whereIn('status', ['revisi_dudi', 'revisi_guru'])
            ->count();

        return view('siswa.riwayat-jurnal', compact(
            'siswa',
            'jurnal',
            'filter',
            'totalJurnal',
            'totalDisetujui',
            'totalMenunggu',
            'totalRevisi'
        ));
    }

    public function notifikasi()
    {
        $siswa = DB::table('siswa')
            ->where('user_id', Auth::id())
            ->first();

        abort_if(!$siswa, 404, 'Data siswa tidak ditemukan.');

        $notifikasi = DB::table('notifikasi')
            ->where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->paginate(10);

        $totalBelumDibaca = DB::table('notifikasi')
            ->where('user_id', Auth::id())
            ->where('dibaca', false)
            ->count();

        return view('siswa.notifikasi', compact(
            'siswa',
            'notifikasi',
            'totalBelumDibaca'
        ));
    }

    public function tandaiSemuaNotifikasiDibaca()
    {
        DB::table('notifikasi')
            ->where('user_id', Auth::id())
            ->where('dibaca', false)
            ->update([
                'dibaca' => true,
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Semua notifikasi berhasil ditandai sudah dibaca.');
    }

    public function profil()
    {
        $siswa = DB::table('siswa')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->where('siswa.user_id', Auth::id())
            ->select(
                'siswa.*',
                'users.nama',
                'users.email',
                'users.username',
                'users.status as status_akun'
            )
            ->first();

        abort_if(!$siswa, 404, 'Data siswa tidak ditemukan.');

        $penempatan = DB::table('penempatan_pkl')
            ->leftJoin('dudi', 'penempatan_pkl.dudi_id', '=', 'dudi.id')
            ->leftJoin('guru', 'penempatan_pkl.guru_id', '=', 'guru.id')
            ->leftJoin('users as user_guru', 'guru.user_id', '=', 'user_guru.id')
            ->where('penempatan_pkl.siswa_id', $siswa->id)
            ->select(
                'penempatan_pkl.*',
                'dudi.nama_perusahaan',
                'dudi.bidang_usaha',
                'dudi.alamat as alamat_perusahaan',
                'dudi.no_hp as no_hp_perusahaan',
                'dudi.penanggung_jawab',
                'user_guru.nama as nama_guru'
            )
            ->orderByDesc('penempatan_pkl.created_at')
            ->first();

        $tahunAjaran = now()->month >= 7
            ? now()->year . '/' . (now()->year + 1)
            : (now()->year - 1) . '/' . now()->year;

        return view('siswa.profil', compact(
            'siswa',
            'penempatan',
            'tahunAjaran'
        ));
    }

    public function riwayatAbsensi()
    {
        $siswa = DB::table('siswa')
            ->where('user_id', Auth::id())
            ->first();

        abort_if(!$siswa, 404, 'Data siswa tidak ditemukan.');

        $perusahaan = DB::table('penempatan_pkl')
            ->join('dudi', 'penempatan_pkl.dudi_id', '=', 'dudi.id')
            ->where('penempatan_pkl.siswa_id', $siswa->id)
            ->orderByDesc('penempatan_pkl.id')
            ->value('dudi.nama_perusahaan');

        $absensis = DB::table('absensi')
            ->where('siswa_id', $siswa->id)
            ->orderByDesc('tanggal')
            ->limit(6)
            ->get();

        return view('siswa.riwayat-absensi', compact(
            'absensis',
            'perusahaan'
        ));
    }
}
