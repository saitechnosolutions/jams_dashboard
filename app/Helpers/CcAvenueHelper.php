<?php

namespace App\Helpers;

class CcAvenueHelper
{
    public static function encrypt($plainText, $key)
    {
        $key = self::hextobin(md5($key));
        $iv = pack("C*", ...range(0, 15));

        $encrypted = openssl_encrypt($plainText, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $iv);

        return bin2hex($encrypted);
    }

    public static function decrypt($encryptedText, $key)
    {
        $key = self::hextobin(md5($key));
        $iv = pack("C*", ...range(0, 15));

        $encryptedText = self::hextobin($encryptedText);

        return openssl_decrypt($encryptedText, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $iv);
    }

    private static function hextobin($hexString)
    {
        return pack("H*", $hexString);
    }
}
