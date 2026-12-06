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
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

// Satu baris per peserta, sama dengan tabel di halaman Peserta
class PesertaExport extends DefaultValueBinder implements FromCollection, ShouldAutoSize, WithCustomValueBinder, WithEvents, WithHeadings, WithMapping
{
    private ?Collection $data = null;

    private int $no = 0;

    public function __construct(private array $filter = []) {}

    public function collection(): Collection
    {
        if ($this->data !== null) {
            return $this->data;
        }

        $registrasi = Registrasi::query()
            ->filter(['kategori' => $this->filter['kategori'] ?? null])
            ->latest()
            ->get();

        $cari = mb_strtolower(trim((string) ($this->filter['search'] ?? '')));
        $baris = [];

        foreach ($registrasi as $reg) {
            foreach ([1, 2, 3] as $i) {
                $nama = $reg->{"anggota$i"};

                if (! $nama) {
                    continue;
                }

                // Cari berdasarkan nama peserta, nama tim, atau kategori
                if ($cari !== '' && ! str_contains(mb_strtolower($nama . ' ' . $reg->nama_tim . ' ' . $reg->kategori), $cari)) {
                    continue;
                }

                $baris[] = (object) [
                    'nama' => $nama,
                    'kategori' => $reg->kategori,
                    'tim' => $reg->nama_tim,
                    'identitas' => $reg->{"identitas$i"},
                    'foto' => $reg->{"foto$i"},
                ];
            }
        }

        return $this->data = new Collection($baris);
    }

    public function headings(): array
    {
        return ['No', 'Nama', 'Kategori', 'Tim', 'Identitas', 'Foto'];
    }

    // Sel gambar dikosongkan dulu, diisi di registerEvents()
    public function map($p): array
    {
        return [++$this->no, $p->nama, $p->kategori, $p->tim, '', ''];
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
                $area = "A1:F{$barisAkhir}";

                $sheet->getStyle('A1:F1')->getFont()->setBold(true);
                $sheet->getStyle('A1:F1')->getFill()->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('F3F4F6');
                $sheet->getStyle($area)->getAlignment()->setVertical('center');
                $sheet->getStyle($area)->getBorders()->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('999999');
                $sheet->freezePane('A2');

                foreach (['E', 'F'] as $kolom) {
                    $sheet->getColumnDimension($kolom)->setAutoSize(false)->setWidth(20);
                }

                foreach ($this->collection()->values() as $index => $p) {
                    $baris = $index + 2; // baris 1 untuk judul kolom
                    $sheet->getRowDimension($baris)->setRowHeight(70);
                    $this->isiFile($sheet, 'E' . $baris, $p->identitas);
                    $this->isiFile($sheet, 'F' . $baris, $p->foto);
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
        register_shutdown_function(static fn () => @unlink($tujuan));

        return $tujuan;
    }
}
