<?php

namespace App\Support;

/**
 * ISO/IEC 18004 Byte-Mode QR Code SVG Generator (Versions 1-14, Error Correction Level L).
 */
class QrCodeSvg
{
    /**
     * Format information bits for Error Correction Level L (01) and Mask 0 (000).
     */
    private const FORMAT_INFO_L_MASK0 = 0x77C4;

    /**
     * Version parameters for Level L: [totalDataCodewords, [[blockCount, dataPerBlock, ecPerBlock], ...]].
     *
     * @var array<int, array{0: int, 1: list<array{0: int, 1: int, 2: int}>}>
     */
    private const VERSION_TABLE_L = [
        1 => [19, [[1, 19, 7]]],
        2 => [34, [[1, 34, 10]]],
        3 => [55, [[1, 55, 15]]],
        4 => [80, [[1, 80, 20]]],
        5 => [108, [[1, 108, 26]]],
        6 => [136, [[2, 68, 18]]],
        7 => [156, [[2, 78, 20]]],
        8 => [194, [[2, 97, 24]]],
        9 => [232, [[2, 116, 30]]],
        10 => [274, [[2, 68, 18], [2, 69, 18]]],
        11 => [324, [[4, 81, 20]]],
        12 => [370, [[2, 92, 24], [2, 93, 24]]],
        13 => [428, [[4, 107, 26]]],
        14 => [461, [[3, 115, 30], [1, 116, 30]]],
    ];

    /**
     * Alignment pattern center coordinates per version.
     *
     * @var array<int, list<int>>
     */
    private const ALIGNMENT_PATTERNS = [
        1 => [],
        2 => [6, 18],
        3 => [6, 22],
        4 => [6, 26],
        5 => [6, 30],
        6 => [6, 34],
        7 => [6, 22, 38],
        8 => [6, 24, 42],
        9 => [6, 26, 46],
        10 => [6, 28, 50],
        11 => [6, 30, 54],
        12 => [6, 32, 58],
        13 => [6, 34, 62],
        14 => [6, 26, 46, 66],
    ];

    /**
     * 18-bit Version Information BCH codes for Versions 7-14.
     *
     * @var array<int, int>
     */
    private const VERSION_INFO_BITS = [
        7 => 0x07C94,
        8 => 0x085BC,
        9 => 0x09A99,
        10 => 0x0A4D3,
        11 => 0x0BBF6,
        12 => 0x0C762,
        13 => 0x0D847,
        14 => 0x0E60D,
    ];

    /** @var array<int, int> */
    private static array $gfExp = [];

    /** @var array<int, int> */
    private static array $gfLog = [];

    public static function generate(string $text, int $pixelSize = 160, int $quietZone = 4): string
    {
        self::initGaloisField();

        $bytes = array_values(unpack('C*', $text) ?: []);
        $byteLen = count($bytes);

        $version = self::selectVersion($byteLen);
        $size = $version * 4 + 17;

        $codewords = self::encodeCodewords($bytes, $version);
        $matrix = self::buildMatrix($version, $size, $codewords);

        $viewBoxSize = $size + ($quietZone * 2);
        $paths = [];

        for ($r = 0; $r < $size; $r++) {
            for ($c = 0; $c < $size; $c++) {
                if ($matrix[$r][$c] === 1) {
                    $x = $c + $quietZone;
                    $y = $r + $quietZone;
                    $paths[] = "M{$x},{$y}h1v1h-1z";
                }
            }
        }

        $pathData = implode('', $paths);

        return sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 %d %d" width="%d" height="%d" shape-rendering="crispEdges" role="img" aria-label="Barcode Verifikasi Kepala Dinas"><rect width="%d" height="%d" fill="#ffffff"/><path d="%s" fill="#000000"/></svg>',
            $viewBoxSize,
            $viewBoxSize,
            $pixelSize,
            $pixelSize,
            $viewBoxSize,
            $viewBoxSize,
            $pathData
        );
    }

    private static function selectVersion(int $byteLen): int
    {
        foreach (self::VERSION_TABLE_L as $version => [$dataCapacity]) {
            $countBits = $version <= 9 ? 8 : 16;
            $requiredBits = 4 + $countBits + ($byteLen * 8);
            if ($requiredBits <= ($dataCapacity * 8)) {
                return $version;
            }
        }

        return 14;
    }

    /**
     * @param  list<int>  $bytes
     * @return list<int>
     */
    private static function encodeCodewords(array $bytes, int $version): array
    {
        [$dataCapacity, $blockSpecs] = self::VERSION_TABLE_L[$version];
        $countBits = $version <= 9 ? 8 : 16;
        $maxBytes = intdiv(($dataCapacity * 8) - 4 - $countBits, 8);
        if (count($bytes) > $maxBytes) {
            $bytes = array_slice($bytes, 0, $maxBytes);
        }

        $bits = [];
        // Mode indicator: Byte mode (0100)
        self::appendBits($bits, 0b0100, 4);
        // Character count indicator
        self::appendBits($bits, count($bytes), $countBits);
        // Payload bytes
        foreach ($bytes as $b) {
            self::appendBits($bits, $b, 8);
        }

        $totalDataBits = $dataCapacity * 8;
        // Terminator (up to 4 zero bits)
        $terminatorLen = min(4, $totalDataBits - count($bits));
        self::appendBits($bits, 0, $terminatorLen);

        // Pad to byte boundary
        while (count($bits) % 8 !== 0) {
            $bits[] = 0;
        }

        // Convert bits to bytes
        $dataBytes = [];
        for ($i = 0; $i < count($bits); $i += 8) {
            $val = 0;
            for ($j = 0; $j < 8; $j++) {
                $val = ($val << 1) | $bits[$i + $j];
            }
            $dataBytes[] = $val;
        }

        // Pad codewords alternating 0xEC and 0x11
        $padToggle = true;
        while (count($dataBytes) < $dataCapacity) {
            $dataBytes[] = $padToggle ? 0xEC : 0x11;
            $padToggle = ! $padToggle;
        }

        // Split into RS blocks and compute EC codewords
        $dataBlocks = [];
        $ecBlocks = [];
        $offset = 0;
        foreach ($blockSpecs as [$blockCount, $dataPerBlock, $ecPerBlock]) {
            for ($b = 0; $b < $blockCount; $b++) {
                $block = array_slice($dataBytes, $offset, $dataPerBlock);
                $offset += $dataPerBlock;
                $dataBlocks[] = $block;
                $ecBlocks[] = self::rsComputeRemainder($block, $ecPerBlock);
            }
        }

        // Interleave data codewords
        $result = [];
        $maxDataBlockLen = max(array_map('count', $dataBlocks));
        for ($i = 0; $i < $maxDataBlockLen; $i++) {
            foreach ($dataBlocks as $block) {
                if ($i < count($block)) {
                    $result[] = $block[$i];
                }
            }
        }

        // Interleave EC codewords
        $maxEcLen = max(array_map('count', $ecBlocks));
        for ($i = 0; $i < $maxEcLen; $i++) {
            foreach ($ecBlocks as $ec) {
                if ($i < count($ec)) {
                    $result[] = $ec[$i];
                }
            }
        }

        return $result;
    }

    /**
     * @param  list<int>  $codewords
     * @return list<list<int>>
     */
    private static function buildMatrix(int $version, int $size, array $codewords): array
    {
        $matrix = array_fill(0, $size, array_fill(0, $size, 0));
        $isFunction = array_fill(0, $size, array_fill(0, $size, false));

        // 1. Finder patterns + separators
        self::placeFinderPattern($matrix, $isFunction, 0, 0, $size);
        self::placeFinderPattern($matrix, $isFunction, 0, $size - 7, $size);
        self::placeFinderPattern($matrix, $isFunction, $size - 7, 0, $size);

        // 2. Timing patterns
        for ($i = 8; $i < $size - 8; $i++) {
            $bit = ($i % 2 === 0) ? 1 : 0;
            $matrix[6][$i] = $bit;
            $isFunction[6][$i] = true;
            $matrix[$i][6] = $bit;
            $isFunction[$i][6] = true;
        }

        // 3. Alignment patterns
        $centers = self::ALIGNMENT_PATTERNS[$version];
        $centerCount = count($centers);
        for ($i = 0; $i < $centerCount; $i++) {
            for ($j = 0; $j < $centerCount; $j++) {
                $r = $centers[$i];
                $c = $centers[$j];
                // Skip corners overlapping finder patterns
                if (($i === 0 && $j === 0) || ($i === 0 && $j === $centerCount - 1) || ($i === $centerCount - 1 && $j === 0)) {
                    continue;
                }
                self::placeAlignmentPattern($matrix, $isFunction, $r, $c);
            }
        }

        // 4. Dark module
        $matrix[4 * $version + 9][8] = 1;
        $isFunction[4 * $version + 9][8] = true;

        // 5. Reserve & place Format Information (Level L, Mask 0)
        self::placeFormatInfo($matrix, $isFunction, $size, self::FORMAT_INFO_L_MASK0);

        // 6. Place Version Information for V7+
        if ($version >= 7 && isset(self::VERSION_INFO_BITS[$version])) {
            self::placeVersionInfo($matrix, $isFunction, $size, self::VERSION_INFO_BITS[$version]);
        }

        // 7. Place data bits in zig-zag order & apply Mask 0: (r + c) % 2 === 0
        $bitStream = [];
        foreach ($codewords as $cw) {
            self::appendBits($bitStream, $cw, 8);
        }

        $bitIdx = 0;
        $totalBits = count($bitStream);
        $upward = true;

        for ($col = $size - 1; $col >= 1; $col -= 2) {
            if ($col === 6) {
                $col = 5;
            }

            for ($step = 0; $step < $size; $step++) {
                $row = $upward ? ($size - 1 - $step) : $step;

                for ($dx = 0; $dx < 2; $dx++) {
                    $c = $col - $dx;
                    if (! $isFunction[$row][$c]) {
                        $bit = $bitIdx < $totalBits ? $bitStream[$bitIdx++] : 0;
                        // Mask 0: invert if (row + col) % 2 === 0
                        if (($row + $c) % 2 === 0) {
                            $bit ^= 1;
                        }
                        $matrix[$row][$c] = $bit;
                    }
                }
            }

            $upward = ! $upward;
        }

        return $matrix;
    }

    /**
     * @param  list<list<int>>  $matrix
     * @param  list<list<bool>>  $isFunction
     */
    private static function placeFinderPattern(array &$matrix, array &$isFunction, int $top, int $left, int $size): void
    {
        for ($dr = -1; $dr <= 7; $dr++) {
            for ($dc = -1; $dc <= 7; $dc++) {
                $r = $top + $dr;
                $c = $left + $dc;
                if ($r < 0 || $r >= $size || $c < 0 || $c >= $size) {
                    continue;
                }

                $inOuter = ($dr >= 0 && $dr <= 6 && $dc >= 0 && $dc <= 6)
                    && ($dr === 0 || $dr === 6 || $dc === 0 || $dc === 6);
                $inInner = ($dr >= 2 && $dr <= 4 && $dc >= 2 && $dc <= 4);

                $matrix[$r][$c] = ($inOuter || $inInner) ? 1 : 0;
                $isFunction[$r][$c] = true;
            }
        }
    }

    /**
     * @param  list<list<int>>  $matrix
     * @param  list<list<bool>>  $isFunction
     */
    private static function placeAlignmentPattern(array &$matrix, array &$isFunction, int $centerR, int $centerC): void
    {
        for ($dr = -2; $dr <= 2; $dr++) {
            for ($dc = -2; $dc <= 2; $dc++) {
                $dist = max(abs($dr), abs($dc));
                $matrix[$centerR + $dr][$centerC + $dc] = ($dist !== 1) ? 1 : 0;
                $isFunction[$centerR + $dr][$centerC + $dc] = true;
            }
        }
    }

    /**
     * @param  list<list<int>>  $matrix
     * @param  list<list<bool>>  $isFunction
     */
    private static function placeFormatInfo(array &$matrix, array &$isFunction, int $size, int $formatBits): void
    {
        // Copy 1 (around top-left finder)
        $coords1 = [
            [8, 0], [8, 1], [8, 2], [8, 3], [8, 4], [8, 5], [8, 7], [8, 8],
            [7, 8], [5, 8], [4, 8], [3, 8], [2, 8], [1, 8], [0, 8],
        ];

        // Copy 2 (bottom-left and top-right)
        $coords2 = [
            [$size - 1, 8], [$size - 2, 8], [$size - 3, 8], [$size - 4, 8],
            [$size - 5, 8], [$size - 6, 8], [$size - 7, 8],
            [8, $size - 8], [8, $size - 7], [8, $size - 6], [8, $size - 5],
            [8, $size - 4], [8, $size - 3], [8, $size - 2], [8, $size - 1],
        ];

        for ($i = 0; $i < 15; $i++) {
            $bit = ($formatBits >> (14 - $i)) & 1;

            [$r1, $c1] = $coords1[$i];
            $matrix[$r1][$c1] = $bit;
            $isFunction[$r1][$c1] = true;

            [$r2, $c2] = $coords2[$i];
            $matrix[$r2][$c2] = $bit;
            $isFunction[$r2][$c2] = true;
        }
    }

    /**
     * @param  list<list<int>>  $matrix
     * @param  list<list<bool>>  $isFunction
     */
    private static function placeVersionInfo(array &$matrix, array &$isFunction, int $size, int $versionBits): void
    {
        for ($i = 0; $i < 18; $i++) {
            $bit = ($versionBits >> $i) & 1;
            $a = $size - 11 + ($i % 3);
            $b = intdiv($i, 3);

            $matrix[$a][$b] = $bit;
            $isFunction[$a][$b] = true;

            $matrix[$b][$a] = $bit;
            $isFunction[$b][$a] = true;
        }
    }

    /**
     * @param  list<int>  $bits
     */
    private static function appendBits(array &$bits, int $value, int $length): void
    {
        for ($i = $length - 1; $i >= 0; $i--) {
            $bits[] = ($value >> $i) & 1;
        }
    }

    private static function initGaloisField(): void
    {
        if (self::$gfExp !== []) {
            return;
        }

        $x = 1;
        for ($i = 0; $i < 255; $i++) {
            self::$gfExp[$i] = $x;
            self::$gfLog[$x] = $i;
            $x <<= 1;
            if ($x & 0x100) {
                $x ^= 0x11D;
            }
        }
        for ($i = 255; $i < 512; $i++) {
            self::$gfExp[$i] = self::$gfExp[$i - 255];
        }
    }

    private static function gfMul(int $a, int $b): int
    {
        if ($a === 0 || $b === 0) {
            return 0;
        }

        return self::$gfExp[self::$gfLog[$a] + self::$gfLog[$b]];
    }

    /**
     * @param  list<int>  $data
     * @return list<int>
     */
    private static function rsComputeRemainder(array $data, int $ecCount): array
    {
        // Build RS generator polynomial of degree $ecCount
        $gen = [1];
        for ($i = 0; $i < $ecCount; $i++) {
            $next = array_fill(0, count($gen) + 1, 0);
            $root = self::$gfExp[$i];
            for ($j = 0; $j < count($gen); $j++) {
                $next[$j] ^= $gen[$j];
                $next[$j + 1] ^= self::gfMul($gen[$j], $root);
            }
            $gen = $next;
        }

        $remainder = array_fill(0, $ecCount, 0);
        foreach ($data as $byte) {
            $factor = $byte ^ array_shift($remainder);
            $remainder[] = 0;
            if ($factor !== 0) {
                for ($i = 0; $i < $ecCount; $i++) {
                    $remainder[$i] ^= self::gfMul($gen[$i + 1], $factor);
                }
            }
        }

        return $remainder;
    }
}
