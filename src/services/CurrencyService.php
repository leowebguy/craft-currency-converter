<?php

/**
 * Currency Converter plugin for Craft CMS
 *
 * @author     Leo Leoncio
 * @see        https://github.com/leowebguy
 * @copyright  Copyright (c) 2024, leowebguy
 */

namespace leowebguy\currencyconverter\services;

use Craft;
use craft\base\Component;
use craft\helpers\App;
use craft\helpers\FileHelper;
use craft\helpers\Json;
use leowebguy\currencyconverter\Currency;
use leowebguy\currencyconverter\models\CurrencyModel;
use Throwable;

class CurrencyService extends Component
{
    /**
     * @param string $from
     * @param string $to
     * @param float|int|string $amount
     * @return float|int|string
     */
    public function getConversion(string $from = 'EUR', string $to = 'USD', float|int|string $amount = 1): float|int|string
    {
        $numAmount = is_numeric($amount) ? (float)$amount : 1.0;

        $path = Craft::$app->getPath()->getStoragePath() . '/currency/';
        $cache = $path . $from . '_' . $to;

        if (!is_dir($path)) {
            FileHelper::createDirectory($path);
        }

        /** @var CurrencyModel|null $settings */
        $settings = Currency::getInstance()?->getSettings();
        $cacheTime = $settings ? (int)$settings->cacheTime : 6;

        if (@file_exists($cache) && @filemtime($cache) > (time() - (60 * 60 * $cacheTime))) {
            $cachedRate = @file_get_contents($cache);
            if ($cachedRate !== false && is_numeric($cachedRate)) {
                return $numAmount * (float)$cachedRate;
            }
        }

        $accessKey = $settings ? App::parseEnv($settings->accessKey) : null;
        if (empty($accessKey)) {
            Craft::error('RapidAPI Key is not configured', __METHOD__);

            return 'RapidAPI Error #1';
        }

        try {
            $client = Craft::createGuzzleClient();
            $response = $client->get('https://currency-converter5.p.rapidapi.com/currency/convert', [
                'query' => [
                    'format' => 'json',
                    'from' => $from,
                    'to' => $to,
                    'amount' => '1',
                ],
                'headers' => [
                    'X-RapidAPI-Key' => $accessKey,
                    'X-RapidAPI-Host' => 'currency-converter5.p.rapidapi.com',
                ],
            ]);
        } catch (Throwable $e) {
            Craft::error('RapidAPI Error | ' . $e->getMessage(), __METHOD__);
            Craft::$app->getErrorHandler()->logException($e);

            return 'RapidAPI Error #1';
        }

        $body = (string)$response->getBody();
        $r = Json::decodeIfJson($body);

        if (is_array($r) && ($r['status'] ?? null) === 'success') {
            $rate = $r['rates'][$to]['rate'] ?? $r['rates'][strtoupper($to)]['rate'] ?? null;
            if ($rate !== null && is_numeric($rate)) {
                @file_put_contents($cache, (string)$rate);

                return $numAmount * (float)$rate;
            }
        } elseif (is_object($r) && isset($r->status) && $r->status === 'success') {
            $rate = $r->rates->$to->rate ?? null;
            if ($rate !== null && is_numeric($rate)) {
                @file_put_contents($cache, (string)$rate);

                return $numAmount * (float)$rate;
            }
        }

        return 'RapidAPI Error #2';
    }
}
