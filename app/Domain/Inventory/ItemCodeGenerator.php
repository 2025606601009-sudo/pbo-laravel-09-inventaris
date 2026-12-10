<?php

namespace App\Domain\Inventory;

use App\Models\Item;

/**
 * Pembuat kode barang otomatis dengan format BRG-0001.
 *
 * Method static dipakai karena proses ini tidak membutuhkan state objek
 * dan bisa dipanggil langsung dari controller saat menyiapkan form.
 */
final class ItemCodeGenerator
{
    /**
     * Constructor privat mencegah pembuatan objek utility class.
     */
    private function __construct() {}

    public static function nextCode(): string
    {
        $lastCode = Item::query()
            ->where('code', 'like', 'BRG-%')
            ->orderByDesc('id')
            ->value('code');

        $nextNumber = $lastCode === null
            ? 1
            : ((int) substr((string) $lastCode, 4)) + 1;

        do {
            $candidate = sprintf('BRG-%04d', $nextNumber);
            $nextNumber++;
        } while (Item::query()->where('code', $candidate)->exists());

        return $candidate;
    }
}
