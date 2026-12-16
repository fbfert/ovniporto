<?php

namespace App\Domain\Localization;

/** Fingerprint of the Portuguese text a translation was made from; line endings and outer spaces don't count. */
final class SourceHash
{
    public static function of(?string $text): string
    {
        return sha1(trim(str_replace("\r\n", "\n", (string) $text)));
    }
}
