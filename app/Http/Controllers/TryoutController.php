<?php

namespace App\Http\Controllers;

use App\Models\Tryout;
use App\Models\Siswa;
use App\Models\JenisKemampuan;
use Illuminate\Http\Request;

class TryoutController extends Controller
{
    public function index(Request $request)
    {
        return inertia('Admin/Akademik/tryout/index', [
            'tryouts' => Tryout::with(['jenisKemampuan', 'siswa'])
                ->when($request->search, function ($query) use ($request) {
                    $query->whereHas('siswa', function ($q) use ($request) {
                        $q->where('nama_siswa', 'like', '%' . $request->search . '%');
                    });
                })
                ->orderBy('periode', 'desc')
                ->paginate(10)
                ->withQueryString(),
            'searchterm' => $request->search,
        ]);
    }

    public function create()
    {
        return inertia('Admin/Akademik/tryout/AddTryout', [
            'siswas' => Siswa::select('nis', 'nama_siswa')->get(),
            'jeniskemampuans' => JenisKemampuan::select('id_kemampuan', 'nama_kemampuan')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|integer|exists:siswa,nis',
            'periode' => 'required|integer|min:1|max:3',
            'jenis_kemampuan' => 'required|array|min:1',
            'jenis_kemampuan.*.id_kemampuan' => 'required|integer|exists:jenis_kemampuan,id_kemampuan',
            'jenis_kemampuan.*.nilai' => 'required|numeric|min:0|max:900',
        ], [
            'nis.required' => 'NIS wajib diisi.',
            'nis.exists' => 'NIS tidak ditemukan.',

            'periode.required' => 'Periode wajib diisi.',
            'periode.min' => 'Periode minimal adalah :min.',
            'periode.max' => 'Periode maksimal adalah :max.',

            'jenis_kemampuan.required' => 'Jenis kemampuan wajib diisi.',
            'jenis_kemampuan.array' => 'Jenis kemampuan harus berupa daftar.',
            'jenis_kemampuan.min' => 'Pilih setidaknya satu jenis kemampuan.',

            'jenis_kemampuan.*.id_kemampuan.required' => 'ID kemampuan wajib diisi untuk setiap jenis kemampuan.',
            'jenis_kemampuan.*.id_kemampuan.exists' => 'ID kemampuan tidak valid untuk salah satu jenis kemampuan.',

            'jenis_kemampuan.*.nilai.required' => 'Nilai wajib diisi untuk setiap jenis kemampuan.',
            'jenis_kemampuan.*.nilai.numeric' => 'Nilai harus berupa angka.',
            'jenis_kemampuan.*.nilai.min' => 'Nilai minimal adalah :min.',
            'jenis_kemampuan.*.nilai.max' => 'Nilai maksimal adalah :max.',
        ]);

        $totalNilai = round(collect($request->jenis_kemampuan)->avg('nilai'));

        $tryout = Tryout::create([
            'nis' => $request->nis,
            'periode' => $request->periode,
            'nilai_tryout' => $totalNilai,
        ]);

        foreach ($request->jenis_kemampuan as $item) {
            $tryout->jenisKemampuan()->attach($item['id_kemampuan'], ['nilai_kemampuan' => $item['nilai']]);
        }

        return redirect()->route('admin.tryout.index')
            ->with('message', 'Berhasil tambah tryout!')
            ->with('status', 'success');
    }

    public function edit(Tryout $tryout)
    {
        $tryout->load('jenisKemampuan');

        return inertia('Admin/Akademik/tryout/EditTryout', [
            'tryout' => [
                'id_tryout' => $tryout->id_tryout,
                'nis' => $tryout->nis,
                'periode' => $tryout->periode,
                'jenis_kemampuan' => $tryout->jenisKemampuan->map(function ($jk) {
                    return [
                        'id_kemampuan' => $jk->id_kemampuan,
                        'nilai' => $jk->pivot->nilai_kemampuan,
                    ];
                }),
            ],
            'siswas' => Siswa::select('nis', 'nama_siswa')->get(),
            'jeniskemampuans' => JenisKemampuan::select('id_kemampuan', 'nama_kemampuan')->get(),
        ]);
    }

    public function update(Request $request, Tryout $tryout)
    {
        $request->validate([
            'nis' => 'required|integer|exists:siswa,nis',
            'periode' => 'required|integer|min:1|max:3',
            'jenis_kemampuan' => 'required|array|min:1',
            'jenis_kemampuan.*.id_kemampuan' => 'required|integer|exists:jenis_kemampuan,id_kemampuan',
            'jenis_kemampuan.*.nilai' => 'required|numeric|min:0|max:900',
        ], [
            'nis.required' => 'NIS wajib diisi.',
            'nis.exists' => 'NIS tidak ditemukan.',

            'periode.required' => 'Periode wajib diisi.',
            'periode.min' => 'Periode minimal adalah :min.',
            'periode.max' => 'Periode maksimal adalah :max.',

            'jenis_kemampuan.required' => 'Jenis kemampuan wajib diisi.',
            'jenis_kemampuan.array' => 'Jenis kemampuan harus berupa daftar.',
            'jenis_kemampuan.min' => 'Pilih setidaknya satu jenis kemampuan.',

            'jenis_kemampuan.*.id_kemampuan.required' => 'ID kemampuan wajib diisi untuk setiap jenis kemampuan.',
            'jenis_kemampuan.*.id_kemampuan.exists' => 'ID kemampuan tidak valid untuk salah satu jenis kemampuan.',

            'jenis_kemampuan.*.nilai.required' => 'Nilai wajib diisi untuk setiap jenis kemampuan.',
            'jenis_kemampuan.*.nilai.numeric' => 'Nilai harus berupa angka.',
            'jenis_kemampuan.*.nilai.min' => 'Nilai minimal adalah :min.',
            'jenis_kemampuan.*.nilai.max' => 'Nilai maksimal adalah :max.',
        ]);

        $totalNilai = round(collect($request->jenis_kemampuan)->avg('nilai'));
        $tryout->update([
            'nis' => $request->nis,
            'periode' => $request->periode,
            'nilai_tryout' => $totalNilai,
        ]);

        $syncData = [];
        foreach ($request->jenis_kemampuan as $item) {
            $syncData[$item['id_kemampuan']] = ['nilai_kemampuan' => $item['nilai']];
        }
        $tryout->jenisKemampuan()->sync($syncData);

        return redirect()->route('admin.tryout.index')
            ->with('message', 'Berhasil update tryout!')
            ->with('status', 'success');
    }

    public function destroy(Tryout $tryout)
    {
        $tryout->delete();
        return redirect()->back()
            ->with('message', 'Data tryout berhasil dihapus!')
            ->with('status', 'success');
    }
}
