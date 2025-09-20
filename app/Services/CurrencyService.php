<?php

namespace App\Services;

class CurrencyService
{
    private const CURRENCY_SYMBOLS = ['RUB', 'USD', 'EUR', 'KZT', 'TRY', 'CNY', 'AED'];
    private const API_URL = 'https://www.cbr-xml-daily.ru/daily_json.js';
    
    private static $rates = null;

    public function getCurrencyRates()
    {
        if (self::$rates === null) {
            $data = json_decode(file_get_contents(self::API_URL));

            self::$rates = ['RUB' => 1];

            foreach (self::CURRENCY_SYMBOLS as $currency) {
                if ($currency !== 'RUB' && isset($data->Valute->$currency)) {
                    if ($data->Valute->$currency->Nominal !== 1) {
                        $data->Valute->$currency->Value = $data->Valute->$currency->Value / $data->Valute->$currency->Nominal;
                        self::$rates[$currency] = $data->Valute->$currency->Value;
                    } else {
                        self::$rates[$currency] = $data->Valute->$currency->Value;
                    }
                }
            }
        }

        return self::$rates;
    }

    public function convert(float $amount, string $from, string $to)
    {
        if ($from === $to) {
            return $amount;
        }

        $rates = self::getCurrencyRates();

        $amountInRubles = $amount * $rates[$from];

        return $amountInRubles / $rates[$to];
    }
}
