<?php

/**
 * Currency Converter plugin for Craft CMS
 *
 * @author     Leo Leoncio
 * @see        https://github.com/leowebguy
 * @copyright  Copyright (c) 2024, leowebguy
 */

namespace leowebguy\currencyconverter\variables;

use leowebguy\currencyconverter\Currency;

class CurrencyVariable
{
    /**
     * @param string $from
     * @param string $to
     * @param float|int|string $amount
     * @return float|int|string
     */
    public function conversion(string $from = 'EUR', string $to = 'USD', float|int|string $amount = 1): float|int|string
    {
        $plugin = Currency::getInstance();
        if ($plugin === null) {
            return 'Plugin not initialized';
        }

        return $plugin->currencyService->getConversion($from, $to, $amount);
    }
}
