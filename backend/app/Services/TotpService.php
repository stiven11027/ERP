<?php

namespace App\Services;

use Illuminate\Support\Str;

class TotpService
{
    private const ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    public function generateSecret(): string
    {
        return $this->base32Encode(random_bytes(20));
    }

    public function provisioningUri(string $secret, string $email, string $issuer = 'Nexo ERP'): string
    {
        return 'otpauth://totp/'.rawurlencode($issuer).':'.rawurlencode($email).'?secret='.$secret.'&issuer='.rawurlencode($issuer).'&algorithm=SHA1&digits=6&period=30';
    }

    public function verify(string $secret, string $code, ?int $timestamp = null): bool
    {
        if (! preg_match('/^\d{6}$/', $code)) return false;
        $counter = intdiv($timestamp ?? time(), 30);
        for ($offset = -1; $offset <= 1; $offset++) if (hash_equals($this->code($secret, $counter + $offset), $code)) return true;
        return false;
    }

    private function code(string $secret, int $counter): string
    {
        $binaryCounter = pack('N2', ($counter >> 32) & 0xffffffff, $counter & 0xffffffff);
        $hash = hash_hmac('sha1', $binaryCounter, $this->base32Decode($secret), true);
        $offset = ord($hash[19]) & 0x0f;
        $value = unpack('N', substr($hash, $offset, 4))[1] & 0x7fffffff;
        return str_pad((string) ($value % 1000000), 6, '0', STR_PAD_LEFT);
    }

    private function base32Encode(string $binary): string
    {
        $bits = ''; foreach (str_split($binary) as $char) $bits .= str_pad(decbin(ord($char)), 8, '0', STR_PAD_LEFT);
        $result = ''; foreach (str_split(str_pad($bits, (int) ceil(strlen($bits) / 5) * 5, '0'), 5) as $chunk) $result .= self::ALPHABET[bindec($chunk)];
        return $result;
    }

    private function base32Decode(string $encoded): string
    {
        $bits = ''; foreach (str_split(strtoupper($encoded)) as $char) { $index = strpos(self::ALPHABET, $char); if ($index === false) continue; $bits .= str_pad(decbin($index), 5, '0', STR_PAD_LEFT); }
        $binary = ''; foreach (str_split(substr($bits, 0, intdiv(strlen($bits), 8) * 8), 8) as $chunk) $binary .= chr(bindec($chunk));
        return $binary;
    }
}
