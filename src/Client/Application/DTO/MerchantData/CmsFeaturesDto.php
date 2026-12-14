<?php

namespace Alma\Client\Application\DTO\MerchantData;

use Alma\Client\Application\DTO\DtoInterface;

class CmsFeaturesDto  implements DtoInterface
{
    private const WIDGET_SETTINGS_KEYS = [
        'format',
        'monochrome',
        'hide_border',
        'transition_delay',
        'hide_if_not_eligible',
        'cards',
    ];

    /**
     * @var bool | null
     */
    private $almaEnabled;

    /**
     * @var bool | null
     */
    private $widgetCartActivated;

    /**
     * @var bool | null
     */
    private $widgetProductActivated;

    /**
     * @var array{format?: string, monochrome?: bool, hide_border?: bool, transition_delay?: int, hide_if_not_eligible?: bool, cards?: string[]}|null
     */
    private $widgetProductSettings;

    /**
     * @var bool | null
     */
    private $widgetCartSameAsProduct;

    /**
     * @var array{format?: string, monochrome?: bool, hide_border?: bool, transition_delay?: int, hide_if_not_eligible?: bool, cards?: string[]}|null
     */
    private $widgetCartSettings;

    /**
     * @var array|null
     */
    private $usedFeePlans;

    /**
     * @var int | null
     */
    private $paymentMethodPosition;

    /**
     * @var bool | null
     */
    private $inPageActivated;

    /**
     * @var bool | null
     */
    private $logActivated;

    /**
     * @var string[]|null
     */
    private $excludedCategories;

    /**
     * @var string[]|null
     */
    private $specificFeatures;

    /**
     * @var string[]|null
     */
    private $countryRestriction;

    /**
     * @var bool | null
     */
    private $isMultisite;

    /**
     * @var bool | null
     */
    private $customWidgetCss;
    /**
     * @var array{name: string, position: int}[]|null  [['name' => 'paypal', 'position' => 2],['name' => 'paypal', 'position' => 2]]
     */
    private $paymentMethodsList;

    /**
     * CmsFeatures constructor.
     * @param array $cmsFeaturesDataArray
     */
    public function __construct(array $cmsFeaturesDataArray)
    {
        // Ensure values are properly initialized
        $this->almaEnabled = $cmsFeaturesDataArray['alma_enabled'] ?? null;
        $this->widgetCartActivated = $cmsFeaturesDataArray['widget_cart_activated'] ?? null;
        $this->widgetProductActivated = $cmsFeaturesDataArray['widget_product_activated'] ?? null;
        $this->widgetProductSettings = $this->widgetSettings($cmsFeaturesDataArray['widget_product_settings'] ?? null);
        $this->widgetCartSameAsProduct = $cmsFeaturesDataArray['widget_cart_same_as_product'] ?? null;
        $this->widgetCartSettings = $this->widgetSettings($cmsFeaturesDataArray['widget_cart_settings'] ?? null);
        $this->usedFeePlans = $cmsFeaturesDataArray['used_fee_plans'] ?? null;
        $this->inPageActivated = $cmsFeaturesDataArray['in_page_activated'] ?? null;
        $this->logActivated = $cmsFeaturesDataArray['log_activated'] ?? null;
        $this->excludedCategories = $cmsFeaturesDataArray['excluded_categories'] ?? null;
        $this->paymentMethodsList = isset($cmsFeaturesDataArray['payment_methods_list']) ? $cmsFeaturesDataArray['payment_methods_list'] : null;
        $this->paymentMethodPosition = $cmsFeaturesDataArray['payment_method_position'] ?? null;
        $this->specificFeatures = $cmsFeaturesDataArray['specific_features'] ?? null;
        $this->countryRestriction = $cmsFeaturesDataArray['country_restriction'] ?? null;
        $this->isMultisite = $cmsFeaturesDataArray['is_multisite'] ?? null;
        $this->customWidgetCss = $cmsFeaturesDataArray['custom_widget_css'] ?? null;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        // Use array_filter with ARRAY_FILTER_USE_BOTH to remove null or empty values
        return array_filter([
            'alma_enabled' => $this->almaEnabled,
            'widget_cart_activated' => $this->widgetCartActivated,
            'widget_product_activated' => $this->widgetProductActivated,
            'widget_product_settings' => $this->widgetProductSettings,
            'widget_cart_same_as_product' => $this->widgetCartSameAsProduct,
            'widget_cart_settings' => $this->widgetCartSettings,
            'used_fee_plans' => $this->usedFeePlans,
            'in_page_activated' => $this->inPageActivated,
            'log_activated' => $this->logActivated,
            'excluded_categories' => $this->excludedCategories,
            'payment_methods_list' => $this->paymentMethodsList,
            'payment_method_position' => $this->paymentMethodPosition,
            'specific_features' => $this->specificFeatures,
            'country_restriction' => $this->countryRestriction,
            'is_multisite' => $this->isMultisite,
            'custom_widget_css' => $this->customWidgetCss,
        ], function ($value) {
            // Keep only values that are not null and not empty
            // But keep false or 0 values
            return !is_null($value) && $value !== '';
        });
    }

    /**
     * @param mixed $settings
     * @return array{format?: string, monochrome?: bool, hide_border?: bool, transition_delay?: int, hide_if_not_eligible?: bool, cards?: string[]}|null
     */
    private function widgetSettings($settings): ?array
    {
        if (!is_array($settings)) {
            return null;
        }

        $settings = array_filter(
            array_intersect_key($settings, array_flip(self::WIDGET_SETTINGS_KEYS)),
            function ($value) {
                return !is_null($value) && $value !== [];
            }
        );

        return $settings === [] ? null : $settings;
    }
}
