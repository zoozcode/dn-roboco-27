<?php

namespace App\Exports;

use App\Models\Registrasi;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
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
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RegistrasiExport extends DefaultValueBinder implements FromCollection, ShouldAutoSize, WithCustomValueBinder, WithEvents, WithHeadings, WithMapping
{
    // Kolom Excel yang berisi file => nama kolom di database
    private const KOLOM_FILE = [
        'G' => 'identitas1',
        'H' => 'foto1',
        'J' => 'identitas2',
        'K' => 'foto2',
        'M' => 'identitas3',
        'N' => 'foto3',
        'O' => 'bukti_pembayaran',
    ];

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
            'No',
            'Nama Tim',
            'Kategori',
            'Email',
            'No. Telepon',
            'Anggota 1',
            'Identitas 1',
            'Pas Foto 1',
            'Anggota 2',
            'Identitas 2',
            'Pas Foto 2',
            'Anggota 3',
            'Identitas 3',
            'Pas Foto 3',
            'Bukti Pembayaran',
            'Tanggal Daftar (WIB)',
        ];
    }

    // Sel gambar dikosongkan dulu, diisi di registerEvents()
    public function map($reg): array
    {
        return [
            ++$this->no,
            $reg->nama_tim,
            $reg->kategori,
            $reg->email_tim,
            $reg->no_telpon,
            $reg->anggota1,
            '',
            '',
            $reg->anggota2,
            '',
            '',
            $reg->anggota3 ?? '-',
            '',
            '',
            '',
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
                set_time_limit(300);
                $sheet = $event->sheet->getDelegate();
                $barisAkhir = $this->collection()->count() + 1;

                $sheet->getStyle('A1:P1')->getFont()->setBold(true);
                $sheet->getStyle("A1:P{$barisAkhir}")->getAlignment()->setVertical('center');

                foreach (array_keys(self::KOLOM_FILE) as $kolom) {
                    $sheet->getColumnDimension($kolom)->setAutoSize(false)->setWidth(20);
                }

                foreach ($this->collection()->values() as $index => $reg) {
                    $baris = $index + 2; // baris 1 untuk judul kolom
                    $sheet->getRowDimension($baris)->setRowHeight(70);

                    foreach (self::KOLOM_FILE as $kolom => $field) {
                        $this->isiFile($sheet, $kolom . $baris, $reg->{$field});
                    }
                }
            },
        ];
    }

    private function isiFile(Worksheet $sheet, string $sel, ?string $file): void
    {
        if (! $file) {
            $sheet->setCellValueExplicit($sel, '-', DataType::TYPE_STRING);

            return;
        }

        if (! Storage::disk('public')->exists($file)) {
            $sheet->setCellValueExplicit($sel, 'File tidak ada', DataType::TYPE_STRING);

            return;
        }

        $gambarKecil = $this->perkecil(Storage::disk('public')->path($file));

        // PDF tidak bisa ditempel sebagai gambar, jadi dibuat tautan
        if (! $gambarKecil) {
            $sheet->setCellValueExplicit($sel, 'Buka file', DataType::TYPE_STRING);
            $sheet->getCell($sel)->getHyperlink()->setUrl(asset('storage/' . $file));
            $sheet->getStyle($sel)->getFont()->setUnderline(true)->getColor()->setRGB('0563C1');

            return;
        }

        $drawing = new Drawing();
        $drawing->setName(basename($file));
        $drawing->setPath($gambarKecil);
        $drawing->setWidthAndHeight(130, 84); // ukuran tampil, proporsi tetap
        $drawing->setCoordinates($sel);
        $drawing->setOffsetX(5);
        $drawing->setOffsetY(4);
        $drawing->setWorksheet($sheet);
    }

    // Salinan gambar berukuran kecil agar file Excel tidak terlalu besar
    private function perkecil(string $path): ?string
    {
        $info = @getimagesize($path);

        if (! $info || ! in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true)) {
            return null;
        }

        $asli = @imagecreatefromstring(file_get_contents($path));

        if (! $asli) {
            return null;
        }

        $skala = min(1, 600 / imagesx($asli), 450 / imagesy($asli));
        $lebar = max(1, (int) round(imagesx($asli) * $skala));
        $tinggi = max(1, (int) round(imagesy($asli) * $skala));

        $kecil = imagecreatetruecolor($lebar, $tinggi);
        imagefill($kecil, 0, 0, imagecolorallocate($kecil, 255, 255, 255));
        imagecopyresampled($kecil, $asli, 0, 0, 0, 0, $lebar, $tinggi, imagesx($asli), imagesy($asli));
        unset($asli);

        // Foto dari HP sering tersimpan miring: putar sesuai data EXIF
        if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $arah = @exif_read_data($path)['Orientation'] ?? 1;
            $sudut = [3 => 180, 6 => -90, 8 => 90][$arah] ?? 0;

            if ($sudut) {
                $kecil = imagerotate($kecil, $sudut, 0);
            }
        }

        $tujuan = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'roboco_' . bin2hex(random_bytes(8)) . '.jpg';
        imagejpeg($kecil, $tujuan, 80);

        // Hapus file sementara setelah unduhan selesai disiapkan
        register_shutdown_function(static fn() => @unlink($tujuan));

        return $tujuan;
    }
}
