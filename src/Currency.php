<?php

/**
 * Currency Converter plugin for Craft CMS
 *
 * @author     Leo Leoncio
 * @see        https://github.com/leowebguy
 * @copyright  Copyright (c) 2024, leowebguy
 */

namespace leowebguy\currencyconverter;

use Craft;
use craft\base\Model;
use craft\base\Plugin;
use craft\web\twig\variables\CraftVariable;
use leowebguy\currencyconverter\models\CurrencyModel;
use leowebguy\currencyconverter\services\CurrencyService;
use leowebguy\currencyconverter\variables\CurrencyVariable;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;
use yii\base\Event;
use yii\base\Exception;

/**
 * @property-read CurrencyService $currencyService
 * @method static Currency|null getInstance()
 * @method CurrencyModel getSettings()
 */
class Currency extends Plugin
{
    public static ?Currency $plugin = null;

    public bool $hasCpSection = false;

    public bool $hasCpSettings = true;

    public function init(): void
    {
        parent::init();
        self::$plugin = $this;

        if (!$this->isInstalled) {
            return;
        }

        $this->setComponents([
            'currencyService' => CurrencyService::class,
        ]);

        Event::on(
            CraftVariable::class,
            CraftVariable::EVENT_INIT,
            static function (Event $event): void {
                /** @var CraftVariable $variable */
                $variable = $event->sender;
                $variable->set('currency', CurrencyVariable::class);
            }
        );

        Craft::info(
            'Currency Converter plugin loaded',
            __METHOD__
        );
    }

    protected function createSettingsModel(): ?Model
    {
        return new CurrencyModel();
    }

    /**
     * @throws SyntaxError
     * @throws Exception
     * @throws RuntimeError
     * @throws LoaderError
     */
    protected function settingsHtml(): ?string
    {
        return Craft::$app->getView()->renderTemplate('currency-converter/settings', [
            'settings' => $this->getSettings(),
        ]);
    }
}
