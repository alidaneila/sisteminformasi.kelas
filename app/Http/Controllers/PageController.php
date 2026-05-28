<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function home()
    {
        $totalMK         = DB::table('jadwal_kuliah')->distinct('mata_kuliah')->count('mata_kuliah');
        $totalAnggota    = DB::table('anggota_kelas')->count();
        $totalPengumuman = DB::table('pengumuman')->count();
        return view('home', compact('totalMK', 'totalAnggota', 'totalPengumuman'));
    }

    public function tentang()
    {
        return view('tentang');
    }

    public function jadwal()
    {
        $jadwal = DB::table('jadwal_kuliah')->orderByRaw("FIELD(hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')")->orderBy('jam')->get();
        return view('jadwal', compact('jadwal'));
    }

    public function exportJadwalCsv()
    {
        $jadwal = DB::table('jadwal_kuliah')->orderByRaw("FIELD(hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')")->orderBy('jam')->get();
        
        $filename = "jadwal_kuliah_sima_" . date('Ymd') . ".csv";
        $handle = fopen('php://output', 'w');
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        fputcsv($handle, ['Hari', 'Jam', 'Mata Kuliah', 'Dosen', 'Ruang']);
        
        foreach ($jadwal as $j) {
            fputcsv($handle, [$j->hari, $j->jam, $j->mata_kuliah, $j->dosen, $j->ruang]);
        }
        
        fclose($handle);
        exit;
    }

    public function importJadwalCsv(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|mimes:csv,txt|max:2048'
        ]);

        $file = $request->file('csv_file');
        $handle = fopen($file->getPathname(), "r");
        
        $header = true;
        DB::beginTransaction();
        try {
            DB::table('jadwal_kuliah')->truncate(); // Bersihkan jadwal lama
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                if ($header) {
                    $header = false;
                    continue;
                }
                
                if (count($data) >= 5) {
                    DB::table('jadwal_kuliah')->insert([
                        'hari'        => $data[0],
                        'jam'         => $data[1],
                        'mata_kuliah' => $data[2],
                        'dosen'       => $data[3],
                        'ruang'       => $data[4],
                        'created_at'  => now(),
                        'updated_at'  => now()
                    ]);
                }
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengimpor CSV. Pastikan format sesuai.');
        }
        fclose($handle);

        return back()->with('success', 'Jadwal kuliah berhasil diimpor!');
    }

    public function pengumuman()
    {
        $pengumuman = DB::table('pengumuman')->orderByDesc('created_at')->get();
        return view('pengumuman', compact('pengumuman'));
    }

    public function galeri()
    {
        $galeri = \App\Models\Galeri::latest()->get();
        return view('galeri', compact('galeri'));
    }

    public function storeGaleri(Request $request)
    {
        $request->validate([
            'photos.*' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'caption' => 'nullable|string|max:255'
        ]);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('public/galeri', $filename);
                
                \App\Models\Galeri::create([
                    'gambar' => $filename,
                    'caption' => $request->caption ?? pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)
                ]);
            }
        }

        return back()->with('success', 'Foto berhasil diunggah!');
    }

    public function destroyGaleri($id)
    {
        $foto = \App\Models\Galeri::findOrFail($id);
        
        if (\Illuminate\Support\Facades\Storage::exists('public/galeri/' . $foto->gambar)) {
            \Illuminate\Support\Facades\Storage::delete('public/galeri/' . $foto->gambar);
        }
        
        $foto->delete();
        
        return back()->with('success', 'Foto berhasil dihapus.');
    }

    public function anggota()
    {
        $anggota = DB::table('anggota_kelas')->orderBy('nim')->get();
        return view('anggota', compact('anggota'));
    }

    public function kontak()
    {
        return view('kontak');
    }

    public function kontakStore(Request $request)
    {
        $request->validate([
            'nama'  => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'pesan' => 'required|string',
        ]);

        DB::table('pesan_kontak')->insert([
            'nama'       => $request->nama,
            'email'      => $request->email,
            'pesan'      => $request->pesan,
            'created_at' => now(),
        ]);

        return back()->with('success', '✅ Pesan berhasil dikirim!');
    }

    public function profile()
    {
        return view('profile');
    }
}
