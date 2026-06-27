<?php

namespace App\Services;

use App\Models\tr_pembayaran;
use App\Models\tr_pengeluaran;
use Carbon\Carbon;

class DashboardService
{
    public function getSummary(int $year)
    {
        $months = [];
        for ($m = 1; $m <= 12; $m++) {
            $date = Carbon::create($year, $m, 1);
            $months[] = [
                'bulan' => $date->translatedFormat('F'),
                'bulan_angka' => $m,
            ];
        }

        $pemasukan = $this->getPemasukanPerBulan($year);
        $pengeluaran = $this->getPengeluaranPerBulan($year);

        $result = [];
        $saldoAwal = 0;

        foreach ($months as $month) {
            $m = $month['bulan_angka'];
            $masuk = $pemasukan[$m] ?? 0;
            $keluar = $pengeluaran[$m] ?? 0;
            $saldoAwal += $masuk - $keluar;

            $result[] = [
                'bulan' => $month['bulan'],
                'bulan_angka' => $m,
                'pemasukan' => $masuk,
                'pengeluaran' => $keluar,
                'saldo' => $saldoAwal,
            ];
        }

        $totalPemasukan = array_sum(array_column($result, 'pemasukan'));
        $totalPengeluaran = array_sum(array_column($result, 'pengeluaran'));

        return [
            'year' => $year,
            'months' => $result,
            'total_pemasukan' => $totalPemasukan,
            'total_pengeluaran' => $totalPengeluaran,
            'total_saldo' => $totalPemasukan - $totalPengeluaran,
        ];
    }

    public function getDetailBulan(int $year, int $month)
    {
        $start = Carbon::create($year, $month, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $pemasukan = tr_pembayaran::whereBetween('tanggal_bayar', [$start, $end])
            ->with(['rumah', 'penghuni', 'tagihan.jenisIuran'])
            ->get()
            ->map(fn($p) => [
                'id' => $p->id,
                'tanggal' => $p->tanggal_bayar->format('Y-m-d'),
                'deskripsi' => $p->keterangan,
                'nominal' => (float) $p->total_bayar,
                'tipe' => 'pemasukan',
                'rumah' => $p->rumah->nomor_rumah ?? '-',
                'penghuni' => $p->penghuni->nama_lengkap ?? '-',
            ]);

        $pengeluaran = tr_pengeluaran::whereBetween('tanggal', [$start, $end])
            ->with(['kategoriPengeluaran', 'user'])
            ->get()
            ->map(fn($p) => [
                'id' => $p->id,
                'tanggal' => $p->tanggal->format('Y-m-d'),
                'deskripsi' => $p->deskripsi . ' (' . ($p->kategoriPengeluaran->nama ?? '-') . ')',
                'nominal' => (float) $p->nominal,
                'tipe' => 'pengeluaran',
                'kategori' => $p->kategoriPengeluaran->nama ?? '-',
                'dicatat_oleh' => $p->user->name ?? '-',
            ]);

        $totalPemasukan = $pemasukan->sum('nominal');
        $totalPengeluaran = $pengeluaran->sum('nominal');

        return [
            'year' => $year,
            'month' => $month,
            'bulan' => $start->translatedFormat('F Y'),
            'total_pemasukan' => $totalPemasukan,
            'total_pengeluaran' => $totalPengeluaran,
            'saldo' => $totalPemasukan - $totalPengeluaran,
            'pemasukan' => $pemasukan,
            'pengeluaran' => $pengeluaran,
        ];
    }

    private function getPemasukanPerBulan(int $year): array
    {
        $data = tr_pembayaran::whereYear('tanggal_bayar', $year)
            ->selectRaw('MONTH(tanggal_bayar) as bulan, SUM(total_bayar) as total')
            ->groupByRaw('MONTH(tanggal_bayar)')
            ->pluck('total', 'bulan')
            ->toArray();

        return $data;
    }

    private function getPengeluaranPerBulan(int $year): array
    {
        $data = tr_pengeluaran::whereYear('tanggal', $year)
            ->selectRaw('MONTH(tanggal) as bulan, SUM(nominal) as total')
            ->groupByRaw('MONTH(tanggal)')
            ->pluck('total', 'bulan')
            ->toArray();

        return $data;
    }
}
