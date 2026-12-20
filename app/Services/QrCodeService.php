<?php

namespace App\Services;

use chillerlan\QRCode\QRCode;

class QrCodeService
{
    /**
     * Generate a local SVG data URI for the given URL without relying on external APIs.
     */
    public function svgDataUri(string $url): string
    {
        return (new QRCode())->render($url);
    }
}
