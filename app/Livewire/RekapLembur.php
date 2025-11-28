<?php

namespace App\Livewire;

use App\Models\Karyawan;
use App\Models\Lembur;
use Livewire\Component;
use Livewire\WithPagination;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Carbon\Carbon;

class RekapLembur extends Component
{
    use WithPagination;

    /** @var string|null Filter ID Karyawan */
    public $filterKaryawan = [];

    /** @var string|null Filter bulan */
    public $filterBulan = '';

    /** @var string|null Filter tahun */
    public $filterTahun;

    /** @var int Jumlah data per halaman */
    public $perPage = 20;

    /** @var string Tema pagination ('tailwind' / 'bootstrap') */
    protected $paginationTheme = 'tailwind';
    // filter
    public $showFilter = false;
    public $search;
    public $fromDate;
    public $toDate;
    public $karyawan_id = [];
    public $status_filter = 'Disetujui';
    public $rentang_waktu;

    // untuk menyimapan data sementara sebelum di filter
    public $filter_temp = [
    'rentang_waktu' => 'hari_ini',
    
    ];
    public function filterSubmit(){
        $this->rentang_waktu = $this->filter_temp['rentang_waktu'];
        $this->showFilter = false;
    }
    private function applyFilters($query){
        $query->when($this->karyawan_id, function ($q) {
            $q->whereIn('karyawan_id', $this->karyawan_id);
        });

        $query->when($this->status_filter, function ($q) {
            $q->where('status', $this->status_filter);
        });

        if ($this->filter_temp['rentang_waktu'] == 'rentang') {
            $query->when($this->fromDate && $this->toDate, function ($q) {
                $q->whereBetween('tanggal', [$this->fromDate, $this->toDate]);
            });
        } else {
            $this->fromDate = null;
            $this->toDate = null;
        }

        switch ($this->rentang_waktu ?? 'hari_ini') {
            case 'hari_ini':
                $query->whereDate('tanggal', now()->toDateString());
                break;
            case '7':
                $query->where('tanggal', '>=', now()->subDays(7));
                break;
            case 'bulan_ini':
                $query->whereMonth('tanggal', now()->month)->whereYear('tanggal', now()->year);
                break;
            case 'bulan_lalu':
                $query->whereMonth('tanggal', now()->subMonth()->month)->whereYear('tanggal', now()->year);
                break;
            case 'tahun_ini':
                $query->whereYear('tanggal', now()->year);
                break;
            case 'kemarin':
                $query->whereDate('tanggal', now()->subDay()->toDateString());
                break;
        }

        return $query;
    }

    /**
     * Ambil data lembur (untuk view atau API)
     */
    private function fetchLemburData()
    {
        $query = Lembur::query();
        return $this->applyFilters($query);
    }

    /**
     * Render view Livewire
     */
    public function render()
    {
        return view('livewire.rekap-lembur', [
            'dataLembur'   => $this->fetchLemburData()->paginate($this->perPage),
            'dataKaryawan' => Karyawan::orderBy('nama_karyawan')->get(),
        ]);
    }

    public function exportExcel()
    {
        $data = $this->fetchLemburData()->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Ambil nama bulan (kalau filter kosong, tampilkan "Semua Bulan")
        $namaBulan = $this->filterBulan
            ? Carbon::createFromDate(null, (int)$this->filterBulan, 1)->translatedFormat('F')
            : 'Semua Bulan';


        $tahun = $this->filterTahun ?: 'Semua Tahun';

        // HEADER UTAMA
        $sheet->mergeCells('A1:G1');
        $sheet->setCellValue('A1', 'Rekap Lembur');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

        // KETERANGAN BULAN & TAHUN
        $sheet->mergeCells('A2:G2');
        $sheet->setCellValue('A2', "Periode: {$namaBulan} {$tahun}");
        $sheet->getStyle('A2')->getFont()->setItalic(true)->setSize(12);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');

        // HEADER KOLOM (mulai dari baris ke-4)
        $sheet->setCellValue('A4', 'No')
            ->setCellValue('B4', 'Nama Karyawan')
            ->setCellValue('C4', 'Tanggal')
            ->setCellValue('D4', 'Jam Mulai')
            ->setCellValue('E4', 'Jam Selesai')
            ->setCellValue('F4', 'Durasi (Jam)')
            ->setCellValue('G4', 'Keterangan');

        $sheet->getStyle('A4:G4')->getFont()->setBold(true);
        $sheet->getStyle('A4:G4')->getAlignment()->setHorizontal('center');

        // Data mulai dari baris 5
        $row = 5;
        $no = 1;
        foreach ($data as $item) {
            $sheet->setCellValue('A' . $row, $no++)
                ->setCellValue('B' . $row, $item->karyawan->nama_karyawan ?? '-')
                ->setCellValue('C' . $row, $item->tanggal)
                ->setCellValue('D' . $row, $item->jam_masuk)
                ->setCellValue('E' . $row, $item->jam_keluar)
                ->setCellValue('F' . $row, $item->durasi ?? '-')
                ->setCellValue('G' . $row, $item->keterangan ?? '-');
            $row++;
        }

        // Set autosize untuk semua kolom
        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Download response
        $writer = new Xlsx($spreadsheet);
        $fileName = 'rekap_lembur_' . $namaBulan . '-' . $tahun . '.xlsx';

        return new StreamedResponse(function () use ($writer) {
            $writer->save('php://output');
        }, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment;filename=\"$fileName\"",
            'Cache-Control' => 'max-age=0',
        ]);
    }


    /**
     * API endpoint untuk ambil data lembur
     */
    public function getDataLemburApi()
    {
        $data = Lembur::all();
        if ($data->isEmpty()) {
            return response()->json([
                'status'  => false,
                'message' => 'Tidak ada data lembur.',
            ], 404);
        }
        return response()->json([
            'status'  => true,
            'message' => 'Data lembur berhasil diambil.',
            'data'    => $data,
        ], 200);
    }
}
