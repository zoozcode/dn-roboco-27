<?php

namespace App\Exports;

use App\Models\Registrasi;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class PesertaExport extends DefaultValueBinder implements FromCollection, ShouldAutoSize, WithCustomValueBinder, WithEvents, WithHeadings, WithMapping
{
    private ?Collection $data = null;

    private int $no = 0;

    public function __construct(private array $filter = []) {}

    public function collection(): Collection
    {
        return $this->data ??= Registrasi::query()->filter($this->filter)->latest()->get();
    }

    public function headings(): array
    {
        return [
            'No', 'Nama Tim', 'Kategori',
            'Anggota 1', 'Anggota 2', 'Anggota 3',
            'Tanggal Daftar (WIB)',
        ];
    }

    public function map($reg): array
    {
        return [
            ++$this->no,
            $reg->nama_tim,
            $reg->kategori,
            $reg->anggota1,
            $reg->anggota2,
            $reg->anggota3 ?: '-',
            $reg->created_at?->timezone('Asia/Jakarta')->format('d-m-Y H:i'),
        ];
    }

    // Teks dari form tidak dijalankan sebagai rumus Excel
    public function bindValue(Cell $cell, mixed $value): bool
    {
        if (is_string($value)) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);

            return true;
        }

        return parent::bindValue($cell, $value);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $barisAkhir = $this->collection()->count() + 1;
                $area = "A1:G{$barisAkhir}";

                $sheet->getStyle('A1:G1')->getFont()->setBold(true);
                $sheet->getStyle('A1:G1')->getFill()->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('F3F4F6');
                $sheet->getStyle($area)->getAlignment()->setVertical('center');
                $sheet->getStyle($area)->getBorders()->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('999999');
                $sheet->freezePane('A2');
            },
        ];
    }
}
