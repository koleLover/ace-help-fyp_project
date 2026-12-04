<?php

namespace App\Support;

/**
 * Turns popup text into safe HTML with bold key words.
 *  - **text** is shown bold (write it in the JSON data where a word needs it)
 *  - ALL-CAPS button names such as REFRESH PREVIEW or + ADD FOLDER are bold automatically
 *  - a role prefix at the start of a line (Cosec:, Director: ...) is bold automatically
 */
class Rich
{
    /** Short names that are normal acronyms, not button labels */
    private const ACRONYMS = ['SSM', 'PDF', 'CTC', 'MFA', 'AR', 'AFS', 'MSIC', 'BO', 'KYC', 'AML', 'PEP', 'ID', 'URL', 'FYE', 'ACE', 'API', 'OTP', 'SMS', 'TIN', 'IC', 'EPF', 'SST', 'FIUU', 'BOD', 'DATUK', 'DATO', 'RBO', 'COSEC', 'ASSISTANT', 'DR', 'CTC', 'RM'];

    public static function html(?string $text): string
    {
        $out = e((string) $text);

        // 1) text written as **bold** in the data
        $out = preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', $out);

        // 2) role prefix at the start, e.g. "Cosec: open Clients ..."
        $out = preg_replace('/^(Firm|Cosec|Assistant|Director):/u', '<strong>$1:</strong>', $out);

        // 3) ALL-CAPS button names (skip plain acronyms and anything already inside a tag)
        $out = preg_replace_callback(
            '/(<strong>.*?<\/strong>)|(?<![A-Za-z0-9])((?:\+ )?[A-Z]{2,}(?:[ \/-][A-Z]{2,})*)(?![A-Za-z0-9])/u',
            function ($m) {
                if (!empty($m[1])) {
                    return $m[1];
                }
                $label = $m[2];
                if (in_array($label, self::ACRONYMS, true)) {
                    return $label;
                }
                return '<strong>' . $label . '</strong>';
            },
            $out
        );

        return $out;
    }
}
