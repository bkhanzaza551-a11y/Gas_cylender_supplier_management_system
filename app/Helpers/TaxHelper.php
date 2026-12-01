<?php

namespace App\Helpers;

class TaxHelper
{
    public static function getStateTax($province, $grossPay)
    {
        $taxRates = [
            'Ontario' => 13,
            'British Columbia' => 12,
            'Alberta' => 5,
            'Quebec' => 14.975,
            'Manitoba' => 12,
            'Saskatchewan' => 11,
            'Nova Scotia' => 15,
            'New Brunswick' => 15,
            'Newfoundland and Labrador' => 15,
            'Prince Edward Island' => 15,
        ];

        // Default tax rate if province not found
        $rate = $taxRates[$province] ?? 13;

        return ($grossPay * $rate) / 100;
    }
}