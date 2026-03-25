<?php

namespace App\Services;

use App\Models\Registration;

class ProofImageGenerator
{
    public function generate(Registration $registration, string $motorPhotoAbsolutePath, string $outputAbsolutePath): void
    {
        $width = 1240;
        $height = 1754;

        $margin = 80;
        $contentLeft = $margin;
        $contentRight = $width - $margin;
        $contentWidth = $contentRight - $contentLeft;

        $img = imagecreatetruecolor($width, $height);

        $white = imagecolorallocate($img, 255, 255, 255);
        $black = imagecolorallocate($img, 0, 0, 0);
        $muted = imagecolorallocate($img, 75, 85, 99);
        $muted2 = imagecolorallocate($img, 107, 114, 128);

        // Theme: yellow + blue accent
        $brandYellow = imagecolorallocate($img, 250, 204, 21);
        $brandBlue = imagecolorallocate($img, 29, 78, 216);
        $softBlue = imagecolorallocate($img, 240, 246, 255);
        $cardBg = imagecolorallocate($img, 249, 250, 251);
        $border = imagecolorallocate($img, 229, 231, 235);

        $fontPath = $this->resolveFontPath();
        $useTtf = (bool) ($fontPath && function_exists('imagettftext'));

        imagefilledrectangle($img, 0, 0, $width, $height, $white);

        // Header
        $headerH = 160;
        imagefilledrectangle($img, 0, 0, $width, $headerH, $brandYellow);

        $logoBoxW = 210;
        $logoPadding = 18;
        $this->drawLogo($img, public_path('logo.png'), $width, $headerH, $margin, 'left', $logoBoxW);

        $titleX = $contentLeft + $logoBoxW + $logoPadding;
        $this->textBold($img, $titleX, 58, 'POLRES SITUBONDO', $black, $fontPath, 34, $useTtf);
        $this->text($img, $titleX, 96, 'SIBER SITUBONDO - Layanan Penggantian Lampu Motor Mudik', $black, $fontPath, 18, $useTtf);
        $this->textBold($img, $titleX, 130, 'BUKTI PENDAFTARAN', $black, $fontPath, 20, $useTtf);

        $y = $headerH + 26;

        // Registration code card
        $codeCardH = 104;
        imagefilledrectangle($img, $contentLeft, $y, $contentRight, $y + $codeCardH, $softBlue);
        imagerectangle($img, $contentLeft, $y, $contentRight, $y + $codeCardH, $border);
        $this->text($img, $contentLeft + 22, $y + 42, 'KODE REGISTRASI', $brandBlue, $fontPath, 16, $useTtf);
        $this->textBold($img, $contentLeft + 22, $y + 82, (string) $registration->registration_code, $black, $fontPath, 30, $useTtf);
        $y += $codeCardH + 22;

        // Data section
        $this->textBold($img, $contentLeft, $y + 26, 'DATA PENDAFTAR', $brandBlue, $fontPath, 18, $useTtf);
        imageline($img, $contentLeft, $y + 40, $contentRight, $y + 40, $border);
        $y += 54;

        $labelW = 250;
        $gap = 18;
        $valueX = $contentLeft + $labelW + $gap;
        $valueMaxW = $contentRight - $valueX;

        $createdAt = optional($registration->created_at)->format('d-m-Y H:i') ?? '-';
        $expiresAt = optional($registration->expires_at)->format('d-m-Y H:i') ?? '-';

        $rows = [
            ['NIK', (string) $registration->nik],
            ['Nama', (string) $registration->nama],
            ['Alamat', (string) $registration->alamat],
            ['Jenis Kelamin', $this->displayGender($registration->jenis_kelamin)],
            ['Nomor Plat', (string) $registration->nomor_plat],
            ['Merk Kendaraan', (string) $registration->merk_kendaraan],
            ['Tahun Kendaraan', (string) $registration->tahun_kendaraan],
            ['Tanggal Daftar', $createdAt],
            ['Berlaku Sampai', $expiresAt],
        ];

        foreach ($rows as [$label, $value]) {
            $rowH = $this->keyValueRow(
                $img,
                $contentLeft,
                $y,
                $labelW,
                $valueX,
                $valueMaxW,
                (string) $label,
                (string) $value,
                $muted2,
                $black,
                $fontPath,
                $useTtf
            );
            $y += $rowH;
        }

        $y += 18;

        // Footer position is fixed from bottom to keep the composition consistent.
        $footerH = 300;
        $footerY = $height - $footerH - 44;

        // Photo panel fills remaining area between data and footer.
        $panelX = $contentLeft;
        $panelW = $contentWidth;
        $panelY = $y;
        $panelH = max(420, ($footerY - $panelY) - 18);

        // If content pushes too far, pull the panel up slightly.
        if (($panelY + $panelH) > ($footerY - 18)) {
            $panelY = max($y, ($footerY - 18) - $panelH);
        }

        imagefilledrectangle($img, $panelX, $panelY, $panelX + $panelW, $panelY + $panelH, $cardBg);
        imagerectangle($img, $panelX, $panelY, $panelX + $panelW, $panelY + $panelH, $border);
        $this->textBold($img, $panelX + 22, $panelY + 40, 'FOTO MOTOR', $muted, $fontPath, 16, $useTtf);

        $photo = $this->loadImage($motorPhotoAbsolutePath);
        if ($photo) {
            $dstMaxW = $panelW - 44;
            $dstMaxH = $panelH - 78;

            $srcW = imagesx($photo);
            $srcH = imagesy($photo);

            $ratio = min($dstMaxW / $srcW, $dstMaxH / $srcH);
            $dstW = (int) floor($srcW * $ratio);
            $dstH = (int) floor($srcH * $ratio);

            $dstX = (int) ($panelX + (($panelW - $dstW) / 2));
            $dstY = (int) ($panelY + 56 + (($dstMaxH - $dstH) / 2));

            imagecopyresampled($img, $photo, $dstX, $dstY, 0, 0, $dstW, $dstH, $srcW, $srcH);
            imagedestroy($photo);
        } else {
            $this->text($img, $panelX + 22, $panelY + 82, 'Gagal memuat foto motor.', $muted, $fontPath, 14, $useTtf);
        }

        // Footer / instructions
        imagefilledrectangle($img, $contentLeft, $footerY, $contentRight, $footerY + $footerH, $softBlue);
        imagerectangle($img, $contentLeft, $footerY, $contentRight, $footerY + $footerH, $border);
        $this->textBold($img, $contentLeft + 22, $footerY + 44, 'TATA CARA MENGGUNAKAN', $brandBlue, $fontPath, 16, $useTtf);

        $steps = [
            '1. Klik tombol Daftar dan isi formulir sesuai data pribadi.',
            '2. Simpan bukti pendaftaran (gambar ini).',
            '3. Kunjungi kantor dan konfirmasi pendaftaran ke Admin Polres Situbondo.',
            '4. Bila tidak hadir selama 7 hari, pendaftaran akan kedaluwarsa.',
        ];

        $sy = $footerY + 66;
        foreach ($steps as $step) {
            $lines = $this->wrapLines($step, $contentWidth - 44, $fontPath, 16, $useTtf, 2);
            foreach ($lines as $line) {
                $this->text($img, $contentLeft + 22, $sy + 20, $line, $black, $fontPath, 16, $useTtf);
                $sy += 28;
            }
        }

        $this->text($img, $contentLeft, $height - 18, 'Siber Situbondo - Sistem Pendaftaran', $muted2, $fontPath, 14, $useTtf);

        @imagepng($img, $outputAbsolutePath);
        imagedestroy($img);
    }

    private function keyValueRow(
        $img,
        int $x,
        int $y,
        int $labelW,
        int $valueX,
        int $valueMaxW,
        string $label,
        string $value,
        int $labelColor,
        int $valueColor,
        ?string $fontPath,
        bool $useTtf
    ): int {
        $labelSize = 15;
        $valueSize = 18;
        $topPad = 6;
        $lineH = 26;

        $labelText = trim($label) !== '' ? strtoupper($label) : '-';
        $value = trim($value) !== '' ? $value : '-';

        $lines = $this->wrapLines($value, $valueMaxW, $fontPath, $valueSize, $useTtf, $label === 'Alamat' ? 3 : 2);
        if ($lines === []) {
            $lines = ['-'];
        }

        $baseline = $y + $topPad + 20;
        $this->text($img, $x, $baseline, $labelText, $labelColor, $fontPath, $labelSize, $useTtf);

        $i = 0;
        foreach ($lines as $line) {
            $this->text($img, $valueX, $baseline + ($i * $lineH), $line, $valueColor, $fontPath, $valueSize, $useTtf);
            $i++;
        }

        $height = $topPad + (count($lines) * $lineH);
        imageline($img, $x, $y + $height, $x + $labelW + 18 + $valueMaxW, $y + $height, imagecolorallocate($img, 243, 244, 246));

        return $height + 8;
    }

    private function row($img, int $x, int $y, string $label, string $value, int $labelColor, int $valueColor, ?string $fontPath, bool $useTtf): void
    {
        if ($useTtf) {
            $this->text($img, $x, $y + 24, $label.':', $labelColor, $fontPath, 18, true);
            $this->text($img, $x + 260, $y + 24, $value, $valueColor, $fontPath, 18, true);
            return;
        }

        imagestring($img, 3, $x, $y, $label.':', $labelColor);
        imagestring($img, 3, $x + 220, $y, $value, $valueColor);
    }

    private function displayGender(?string $value): string
    {
        $raw = trim((string) $value);
        if ($raw === '') {
            return '-';
        }

        $upper = function_exists('mb_strtoupper') ? mb_strtoupper($raw) : strtoupper($raw);

        return match ($upper) {
            'L', 'LAKI', 'LAKI-LAKI', 'LAKI LAKI', 'PRIA' => 'Laki-laki',
            'P', 'PEREMPUAN', 'WANITA' => 'Perempuan',
            default => $raw,
        };
    }

    private function text($img, int $x, int $yBaseline, string $text, int $color, ?string $fontPath, int $size, bool $useTtf): void
    {
        if ($useTtf && $fontPath) {
            @imagettftext($img, $size, 0, $x, $yBaseline, $color, $fontPath, $text);
            return;
        }

        // Fallback: built-in bitmap font.
        $font = 3;
        if ($size >= 20) {
            $font = 5;
        } elseif ($size >= 16) {
            $font = 4;
        }

        imagestring($img, $font, $x, max(0, $yBaseline - 18), $text, $color);
    }

    private function textBold($img, int $x, int $yBaseline, string $text, int $color, ?string $fontPath, int $size, bool $useTtf): void
    {
        // Simulate bold by drawing twice with a small horizontal offset.
        $this->text($img, $x, $yBaseline, $text, $color, $fontPath, $size, $useTtf);
        $this->text($img, $x + 1, $yBaseline, $text, $color, $fontPath, $size, $useTtf);
    }

    private function resolveFontPath(): ?string
    {
        $candidates = [
            storage_path('app/fonts/brand.ttf'),
            public_path('fonts/brand.ttf'),
            // Common Windows fonts (Laragon)
            'C:\\Windows\\Fonts\\segoeui.ttf',
            'C:\\Windows\\Fonts\\arial.ttf',
            // Common Linux font path
            '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf',
        ];

        foreach ($candidates as $path) {
            if (is_string($path) && is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    /**
     * @return array<int, string>
     */
    private function wrapLines(string $text, int $maxWidth, ?string $fontPath, int $fontSize, bool $useTtf, int $maxLines = 0): array
    {
        $text = preg_replace('/\s+/', ' ', trim($text)) ?? '';
        if ($text === '') {
            return [];
        }

        if (! $useTtf || ! $fontPath) {
            $wrapped = wordwrap($text, max(1, (int) floor($maxWidth / 9)), "\n", true);
            $lines = array_values(array_filter(explode("\n", $wrapped), static fn ($l) => trim($l) !== ''));
            return $this->capLines($lines, $maxLines);
        }

        $words = preg_split('/\s+/', $text) ?: [];
        $lines = [];
        $current = '';

        foreach ($words as $word) {
            $candidate = $current === '' ? $word : ($current.' '.$word);

            if ($this->ttfTextWidth($candidate, $fontPath, $fontSize) <= $maxWidth) {
                $current = $candidate;
                continue;
            }

            if ($current !== '') {
                $lines[] = $current;
                $current = $word;
            } else {
                // Single very long word: force break.
                $lines[] = $this->truncateToWidth($word, $maxWidth, $fontPath, $fontSize);
                $current = '';
            }

            if ($maxLines > 0 && count($lines) >= $maxLines) {
                break;
            }
        }

        if ($current !== '' && ($maxLines === 0 || count($lines) < $maxLines)) {
            $lines[] = $current;
        }

        return $this->capLines($lines, $maxLines);
    }

    /**
     * @param  array<int, string>  $lines
     * @return array<int, string>
     */
    private function capLines(array $lines, int $maxLines): array
    {
        if ($maxLines <= 0 || count($lines) <= $maxLines) {
            return $lines;
        }

        $lines = array_slice($lines, 0, $maxLines);
        $lastIndex = $maxLines - 1;
        $lines[$lastIndex] = rtrim($lines[$lastIndex]).'...';

        return $lines;
    }

    private function ttfTextWidth(string $text, string $fontPath, int $size): int
    {
        $box = @imagettfbbox($size, 0, $fontPath, $text);
        if (! is_array($box) || count($box) < 8) {
            return (int) ($this->strLength($text) * ($size * 0.55));
        }

        $xs = [$box[0], $box[2], $box[4], $box[6]];
        return (int) (max($xs) - min($xs));
    }

    private function truncateToWidth(string $text, int $maxWidth, string $fontPath, int $size): string
    {
        $text = trim($text);
        if ($text === '') {
            return '';
        }

        $ellipsis = '...';
        if ($this->ttfTextWidth($text, $fontPath, $size) <= $maxWidth) {
            return $text;
        }

        $low = 0;
        $high = $this->strLength($text);
        while ($low < $high) {
            $mid = (int) ceil(($low + $high) / 2);
            $candidate = $this->strSubstr($text, 0, $mid).$ellipsis;
            if ($this->ttfTextWidth($candidate, $fontPath, $size) <= $maxWidth) {
                $low = $mid;
            } else {
                $high = $mid - 1;
            }
        }

        return $this->strSubstr($text, 0, max(0, $low)).$ellipsis;
    }

    private function strLength(string $text): int
    {
        return function_exists('mb_strlen') ? (int) mb_strlen($text) : strlen($text);
    }

    private function strSubstr(string $text, int $start, ?int $length = null): string
    {
        if (function_exists('mb_substr')) {
            return $length === null
                ? (string) mb_substr($text, $start)
                : (string) mb_substr($text, $start, $length);
        }

        return $length === null
            ? (string) substr($text, $start)
            : (string) substr($text, $start, $length);
    }

    private function loadImage(string $path)
    {
        if (! is_file($path)) {
            return null;
        }

        $info = @getimagesize($path);
        if (! $info) {
            return null;
        }

        return match ($info[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG => @imagecreatefrompng($path),
            default => null,
        };
    }

    private function drawLogo($img, string $logoPath, int $canvasWidth, int $headerHeight, int $outerMargin, string $align = 'right', int $maxW = 220): void
    {
        $logo = $this->loadImage($logoPath);
        if (! $logo) {
            return;
        }

        // Ensure alpha is preserved for PNG logos.
        @imagealphablending($logo, true);
        @imagesavealpha($logo, true);

        $srcW = imagesx($logo);
        $srcH = imagesy($logo);

        $padding = 16;
        $maxH = $headerHeight - ($padding * 2);
        $maxW = max(80, $maxW);

        $ratio = min($maxW / $srcW, $maxH / $srcH, 1);
        $dstW = (int) floor($srcW * $ratio);
        $dstH = (int) floor($srcH * $ratio);

        $dstX = $align === 'left'
            ? $outerMargin
            : ($canvasWidth - $outerMargin - $dstW);
        $dstY = (int) floor(($headerHeight - $dstH) / 2);

        @imagecopyresampled($img, $logo, $dstX, $dstY, 0, 0, $dstW, $dstH, $srcW, $srcH);
        imagedestroy($logo);
    }
}
