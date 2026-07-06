<?php

namespace App\Exports;

use App\Models\Transaksi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LaporanExport implements FromCollection, WithHeadings
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $query = Transaksi::with('kategori')
            ->where('user_id', auth()->id());

        if ($this->request->filled('tanggal_awal')) {
            $query->whereDate('tanggal', '>=', $this->request->tanggal_awal);
        }

        if ($this->request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal', '<=', $this->request->tanggal_akhir);
        }

        if ($this->request->filled('jenis')) {
            $query->where('jenis', $this->request->jenis);
        }

        if ($this->request->filled('kategori_id')) {
            $query->where('kategori_id', $this->request->kategori_id);
        }

        return $query->latest()
            ->get()
            ->map(function ($item) {
                return [
                    'Tanggal' => $item->tanggal,
                    'Kategori' => $item->kategori->nama ?? '-',
                    'Deskripsi' => $item->deskripsi,
                    'Jenis' => ucfirst($item->jenis),
                    'Nominal' => $item->nominal,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Kategori',
            'Deskripsi',
            'Jenis',
            'Nominal',
        ];
    }
}