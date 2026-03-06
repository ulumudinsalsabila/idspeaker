<?php

namespace App\Services;

/**
 * Builds WhatsApp wa.me link with pre-filled message based on reservation status.
 */
class WhatsAppReservationMessageService
{
    public static function getWhatsAppUrl($reservation): string
    {
        $status = strtolower(trim((string) self::get($reservation, ['status', 'status_label'], '')));
        $namaAcara = self::get($reservation, ['event_name', 'nama_acara', 'event_title', 'title'], '-');
        $nama = self::get($reservation, ['nama', 'name', 'nama_pemesan', 'customer_name'], '-');
        $noHp = self::get($reservation, ['phone', 'no_hp', 'no_telp', 'telp'], '');

        $waDigits = preg_replace('/\D/', '', (string) $noHp);
        if ($waDigits === '') {
            return '#';
        }
        if (str_starts_with($waDigits, '0')) {
            $waDigits = '62' . substr($waDigits, 1);
        } elseif (!str_starts_with($waDigits, '62')) {
            $waDigits = '62' . ltrim($waDigits, '0');
        }

        $message = self::buildMessage($status, $namaAcara, $nama, $noHp);
        return 'https://wa.me/' . $waDigits . '?text=' . rawurlencode($message);
    }

    protected static function buildMessage(string $status, string $namaAcara, string $nama, string $noHp): string
    {
        if (in_array($status, ['completed', 'paid', 'selesai', 'lunas'], true)) {
            return "Terima kasih, pembayaran sudah diterima. Untuk kelancaran acara, jika ada yang ingin didiskusikan silakan hubungi kami. — Acara: {$namaAcara}";
        }
        if (in_array($status, ['transfered', 'transfer', 'transferred', 'transfer_received'], true)) {
            return "Terima kasih, bukti transfer sudah kami terima. Jika ada yang perlu didiskusikan terkait acara, silakan hubungi kami. — Acara: {$namaAcara}";
        }
        if (in_array($status, ['rejected', 'ditolak', 'cancelled', 'canceled'], true)) {
            return "Halo, terkait reservasi acara — {$namaAcara} ({$nama} / {$noHp}).";
        }
        return "Kontak Acara: {$namaAcara} — {$nama} ({$noHp})";
    }

    protected static function get($reservation, array $keys, $default = '')
    {
        foreach ($keys as $key) {
            if (is_object($reservation) && isset($reservation->{$key})) {
                $v = $reservation->{$key};
                if ($v !== null && $v !== '') {
                    return $v;
                }
            }
            if (is_array($reservation) && array_key_exists($key, $reservation)) {
                $v = $reservation[$key];
                if ($v !== null && $v !== '') {
                    return $v;
                }
            }
        }
        return $default;
    }
}
