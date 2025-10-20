<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NipFormat implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Format NIP: GRU-001, GRU-002, dll
        $pattern = '/^(GRU|ADM)-\d{3,}$/';
        
        if (!preg_match($pattern, $value)) {
            $fail('Format NIP tidak valid. Contoh: GRU-001');
        }
    }
}
