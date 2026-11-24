<?php
namespace App\Services;
use App\Contracts\QRCodeGeneratorInterface;

/** Creates a compact visual ticket mark from a ticket's unique code. */
class TicketMarkGenerator implements QRCodeGeneratorInterface
{
    public function generate(string $data): string
    {
        $hash = hash('sha256', $data);
        $cells = '';
        for ($y = 0; $y < 13; $y++) for ($x = 0; $x < 13; $x++) {
            $bit = hexdec($hash[($x + $y * 13) % 64]) >> (($x + $y) % 4) & 1;
            if (($x < 3 && $y < 3) || ($x > 9 && $y < 3) || ($x < 3 && $y > 9)) $bit = ($x % 2 === 0 || $y % 2 === 0) ? 1 : 0;
            if ($bit) $cells .= '<rect x="'.($x * 5).'" y="'.($y * 5).'" width="4" height="4" rx=".5" fill="#203b33"/>';
        }
        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 65 65" role="img" aria-label="Ticket mark"><rect width="65" height="65" rx="5" fill="#fff"/>'.$cells.'</svg>';
    }
}
