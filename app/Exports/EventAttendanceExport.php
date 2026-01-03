<?php

namespace App\Exports;

use App\Models\MiniBootcampEvent;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

/* Helper tanggal bahasa Indonesia */
if (!function_exists('tgl_indo')) {
    function tgl_indo($tgl, $format = 'd F Y') {
        return Carbon::parse($tgl)->locale('id')->translatedFormat($format);
    }
}

class EventAttendanceExport implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths, WithEvents
{
    protected $eventId;
    protected $event;

    public function __construct($eventId)
    {
        $this->eventId = $eventId;
        $this->event   = MiniBootcampEvent::find($eventId);
    }

    public function collection()
    {
        $participants = DB::table('event_registrations')
            ->select(
                'event_registrations.reg_id',
                'users.name',
                'users.email',
                'event_registrations.status',
                'event_registrations.created_at'
            )
            ->leftJoin('users', 'event_registrations.user_id', '=', 'users.user_id')
            ->where('event_registrations.event_id', $this->eventId)
            ->orderBy('event_registrations.created_at', 'ASC')
            ->get();

        return $participants->map(function ($item, $index) {
            return [
                'NO'           => $index + 1,
                'NAMA PESERTA' => $item->name ?? 'Guest',
                'EMAIL'        => $item->email ?? '-',
                'TANDA TANGAN' => '',
                'KETERANGAN'   => '',
            ];
        });
    }

    public function headings(): array
    {
        return [
            ['DAFTAR HADIR PESERTA EVENT'],
            [],
            ['Judul Event : ' . ($this->event->judul ?? '-')],
            ['Tanggal       : ' . ($this->event->tgl_mulai ? tgl_indo($this->event->tgl_mulai) : '-')],
            ['Lokasi        : ' . ($this->event->lokasi ?? '-')],
            ['Kuota         : ' . ($this->event->kuota ?? '0') . ' orang'],
            [],
            ['NO', 'NAMA PESERTA', 'EMAIL', 'TANDA TANGAN', 'KETERANGAN']
        ];
    }

    public function title(): string
    {
        return 'Daftar Hadir';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 8,
            'B' => 40,
            'C' => 35,
            'D' => 25,
            'E' => 20,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('A1:E1');

        // judul utama
        $sheet->getStyle('A1')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 16],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // baris info (3-6)
        $sheet->getStyle('A3:A6')->applyFromArray([
            'font'      => ['bold' => true],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_LEFT,
                'indent'     => 2,
            ],
        ]);

        // header tabel
        $sheet->getStyle('A8:E8')->applyFromArray([
            'font'      => [
                'bold'  => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill'      => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1E3A8A'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
            ],
            'borders'   => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN],
            ],
        ]);

        $lastRow = $sheet->getHighestRow();
        if ($lastRow > 8) {
            $tableRange = 'A9:E' . $lastRow;
            $sheet->getStyle($tableRange)->applyFromArray([
                'borders'   => [
                    'allBorders' => ['borderStyle' => Border::BORDER_THIN],
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]);

            // zebra strip
            for ($row = 9; $row <= $lastRow; $row++) {
                if ($row % 2 == 0) {
                    $sheet->getStyle('A' . $row . ':E' . $row)->applyFromArray([
                        'fill' => [
                            'fillType'   => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => 'F3F4F6'],
                        ],
                    ]);
                }
            }

            // center kolom NO
            $sheet->getStyle('A9:A' . $lastRow)->applyFromArray([
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ]);

            // tinggi baris tanda tangan
            $sheet->getRowDimension(9)->setRowHeight(60);
            for ($row = 10; $row <= $lastRow; $row++) {
                $sheet->getRowDimension($row)->setRowHeight(40);
            }
        }

        // tinggi header
        $sheet->getRowDimension(1)->setRowHeight(30);
        $sheet->getRowDimension(8)->setRowHeight(25);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $event->sheet->getDelegate()->getColumnDimension('B')->setAutoSize(true);
                $event->sheet->getDelegate()->getColumnDimension('C')->setAutoSize(true);
                $event->sheet->getDelegate()->freezePane('A9');
            },
        ];
    }
}