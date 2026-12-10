const numberFormatter = new Intl.NumberFormat('id-ID');

/**
 * Format angka dengan pemisah ribuan gaya Indonesia.
 */
export function formatNumber(value: number | string | null | undefined): string {
    return numberFormatter.format(Number(value ?? 0));
}

function parseDate(value: string): Date {
    // Tanggal dari Laravel bisa berbentuk 2026-12-09 atau ISO lengkap.
    const datePart = value.slice(0, 10).split('-').map(Number);

    if (datePart.length === 3) {
        return new Date(datePart[0], datePart[1] - 1, datePart[2]);
    }

    return new Date(value);
}

/**
 * Format tanggal menjadi contoh: 09 Des 2026.
 */
export function formatDate(value: string | null | undefined): string {
    if (!value) {
        return '-';
    }

    return parseDate(value).toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    });
}

/**
 * Format tanggal dan waktu menjadi contoh: 09 Des 2026, 14.30.
 */
export function formatDateTime(value: string | null | undefined): string {
    if (!value) {
        return '-';
    }

    return new Date(value).toLocaleString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
}

/**
 * Ambil bagian tanggal (YYYY-MM-DD) untuk value input type="date".
 */
export function toDateInput(value: string | null | undefined): string {
    return value ? value.slice(0, 10) : '';
}
