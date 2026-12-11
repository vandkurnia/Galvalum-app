<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AkunBayarModel;
use App\Models\BukubesarModel;
use App\Models\KategoriModel;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BukubesarController extends Controller
{
    public function index(Request $request)
    {
        $start_date = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $end_date = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());
        
        // $dataBukuBesar = BukubesarModel::all();
        $dataBukuBesar = ([]);
        $dataAkunBayar = AkunBayarModel::all();
        $dataKategori = KategoriModel::all();

        return view('bukubesar.index', compact('dataBukuBesar', 'dataAkunBayar', 'dataKategori', 'start_date', 'end_date'));
    }

    public function filter(Request $request)
    {
        
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');
        $limit = $request->input('length');
        $search = $request->input('search.value', '');
        $start = $request->input('start');
        $order = $request->input('order.0.name', '');
        
        $bukuBesarQuery = BukubesarModel::query();
        $bukuBesarQuery->select([
            'hash_id_bukubesar',
            'tanggal',
            'kategori',
            'keterangan',
            'debit',
            'kredit'
        ]);

        if (!$search) {
            $bukuBesarQuery->whereRaw('(DATE(tanggal) >= ?) AND (DATE(tanggal) <= ?)', 
                [$start_date, $end_date]);
        } else {
            $bukuBesarQuery->where(function ($query) use ($search) {
                $query->orWhere('keterangan', 'LIKE', "%{$search}%")
                    ->orWhere('kategori', 'LIKE', "%{$search}%")
                    ->orWhere('debit', 'LIKE', "%{$search}%")
                    ->orWhere('kredit', 'LIKE', "%{$search}%");
            });
        }
        
        
        if ($order) {
            $bukuBesarQuery->orderBy(strtolower($order), $request->input('order.0.dir', ''));
        } else {
            $bukuBesarQuery->orderBy('id_bukubesar', 'desc');
        }

        $total = $bukuBesarQuery->count();

        $bukuBesarQuery->skip($start)->limit($limit);

        $bukuBesarQuery = $bukuBesarQuery->get();

        if ($request->ajax()) {
            return response()->json([
                'draw' => $request->draw,
                'recordsTotal' => $total,
                'recordsFiltered' => $total,
                'data' => $bukuBesarQuery
            ]);
        }
        
        // $tanggal_awal = $request->tanggal_awal;
        $dataAkunBayar = AkunBayarModel::all();
        $dataKategori = KategoriModel::all();
        $dataBukuBesar = $bukuBesarQuery;
        
        // // Logika untuk mengambil data dan menampilkan laporan kas keluar
        return view('bukubesar.index', compact('dataBukuBesar', 'dataAkunBayar', 'dataKategori', 'start_date', 'end_date'));
    }

    public function edit(Request $request, $id)
    {
        $dataBukuBesar = BukubesarModel::where('hash_id_bukubesar', $id)->first();
        if (!$dataBukuBesar) {
            return response()->json([
                'code' => 404,
                'message' => 'Not found',
                'data' => null
            ], 404);
        }


        return response()->json([
            'code' => 200,
            'message' => 'Success',
            'data' => view('bukubesar.edit', compact('dataBukuBesar'))->render()
        ], 200);
    }
    public function store(Request $request)
    {

        $data = $request->validate([
            'id_akunbayar' => 'nullable|exists:akun_bayar,hash_id_akunbayar',
            'tanggal' => 'required|date',
            'kategori' => 'required|max:255',
            'keterangan' => 'required|max:255',
            'tipe_bukubesar' => 'required|in:debit,kredit',
            'nominal' => 'required|numeric',
        ]);




        $akunBayar = AkunBayarModel::where('hash_id_akunbayar', $data['id_akunbayar'])->first();

        if ($akunBayar) {
            if ($data['tipe_bukubesar'] === 'debit') {
                $akunBayar->saldo += $data['nominal'];
            } else {
                // Tambahkan kredit ke saldo jika tipe bukubesar bukan debit
                $akunBayar->saldo -= $data['nominal'];
            }

            // Simpan perubahan saldo di AkunBayar
            $akunBayar->save();

            

            $dataBukuBesar = [
                'id_akunbayar' => $akunBayar->id_akunbayar,
                'tanggal' => $data['tanggal'],
                'kategori' => $data['kategori'],
                'keterangan' => $data['keterangan'],
                'debit' => $data['tipe_bukubesar'] === 'debit' ? $data['nominal'] : 0,
                'kredit' => $data['tipe_bukubesar'] === 'kredit' ? $data['nominal'] : 0,
            ];

            BukubesarModel::create($dataBukuBesar);

            return redirect()->route('bukubesar.index')->with('success', 'Data berhasil disimpan');
        } else {
            return redirect()->back()->with('error', 'AkunBayar tidak ditemukan');
        }

        return redirect()->route('bukubesar.index')->with('success', 'Bukubesar berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'tanggal' => 'required|date',
            'kategori' => 'required|max:255',
            'keterangan' => 'required|max:255',
        ]);

        $bukubesar = BukubesarModel::findOrFail($id);
        $bukubesar->update([
            'tanggal' => $data['tanggal'],
            'kategori' => $data['kategori'],
            'keterangan' => $data['keterangan'],
        ]);

        return redirect()->route('bukubesar.index')->with('success', 'Bukubesar berhasil diupdate');
    }

    public function destroy($id)
    {
        // $user = User::findOrFail($id);
        // $user->delete();
        $dataBukuBesar = BukubesarModel::where('hash_id_bukubesar', $id)->first();


        if ($dataBukuBesar) {

            // Ambil akun bayar berdasarkan id_akunbayar di bukubesar
            $akunBayar = AkunBayarModel::where('id_akunbayar', $dataBukuBesar->id_akunbayar)->first();

            if ($akunBayar) {
                // Kurangi saldo jika tipe dataB$dataBukuBesar adalah kredit
                if ($dataBukuBesar->kredit > 0) {
                    $akunBayar->saldo += $dataBukuBesar->kredit;
                }
                // Tambah saldo jika tipe dataB$dataBukuBesar adalah debit
                if ($dataBukuBesar->debit > 0) {
                    $akunBayar->saldo -= $dataBukuBesar->debit;
                }

                // Simpan perubahan saldo di AkunBayar
                $akunBayar->save();
            }
            $dataBukuBesar->delete();

            return redirect()->route('bukubesar.index')->with('success', 'Bukubesar dihapus');
        } else {
            return redirect()->route('bukubesar.index')->with('error', 'Bukubesar gagal dihapus');
        }
    }
}
