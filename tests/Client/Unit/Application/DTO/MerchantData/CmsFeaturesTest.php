<?php

namespace Alma\Client\Tests\Unit\Application\DTO\MerchantData;

use Alma\Client\Application\DTO\MerchantData\CmsFeaturesDto;
use Mockery\Adapter\Phpunit\MockeryTestCase;

class CmsFeaturesTest extends MockeryTestCase
{
	public function testConstructorSetsValuesCorrectly()
	{
		$data = [
			'alma_enabled' => true,
			'widget_cart_activated' => true,
			'widget_product_activated' => false,
			'used_fee_plans' => ['Plan A'],
			'payment_methods_list' => [['name' => 'alma', 'position' => 1], ['name' => 'paypal', 'position' => 2]],
			'payment_method_position' => 1,
			'in_page_activated' => true,
			'log_activated' => false,
			'excluded_categories' => ['category1', 'category2'],
			'specific_features' => ['feature1', 'feature2'],
			'country_restriction' => ['FR', 'US'],
			'is_multisite' => false,
			'custom_widget_css' => true,
		];

		$cmsFeatures = new CmsFeaturesDto($data);

		$this->assertTrue($cmsFeatures->toArray()['alma_enabled']);
		$this->assertTrue($cmsFeatures->toArray()['widget_cart_activated']);
		$this->assertFalse($cmsFeatures->toArray()['widget_product_activated']);
		$this->assertEquals(['Plan A'], $cmsFeatures->toArray()['used_fee_plans']);
		$this->assertEquals([['name' => 'alma', 'position' => 1], ['name' => 'paypal', 'position' => 2]], $cmsFeatures->toArray()['payment_methods_list']);
		$this->assertEquals(1, $cmsFeatures->toArray()['payment_method_position']);
		$this->assertTrue($cmsFeatures->toArray()['in_page_activated']);
		$this->assertFalse($cmsFeatures->toArray()['log_activated']);
		$this->assertEquals(['category1', 'category2'], $cmsFeatures->toArray()['excluded_categories']);
		$this->assertEquals(['feature1', 'feature2'], $cmsFeatures->toArray()['specific_features']);
		$this->assertEquals(['FR', 'US'], $cmsFeatures->toArray()['country_restriction']);
		$this->assertFalse($cmsFeatures->toArray()['is_multisite']);
		$this->assertTrue($cmsFeatures->toArray()['custom_widget_css']);
	}

	public function testConstructorHandlesNullValuesCorrectly()
	{
		$data = [
			'alma_enabled' => null,
			'widget_cart_activated' => null,
			'widget_product_activated' => null,
			'used_fee_plans' => null,
			'payment_methods_list' => null,
			'payment_method_position' => null,
			'in_page_activated' => null,
			'log_activated' => null,
			'excluded_categories' => null,
			'specific_features' => null,
			'country_restriction' => null,
			'is_multisite' => null,
			'custom_widget_css' => null,
			'widget_product_settings' => null,
			'widget_cart_same_as_product' => null,
			'widget_cart_settings' => null,
		];

		$cmsFeatures = new CmsFeaturesDto($data);
		$properties = $cmsFeatures->toArray();

        $this->assertArrayNotHasKey('widget_product_settings', $properties);
        $this->assertArrayNotHasKey('widget_cart_same_as_product', $properties);
        $this->assertArrayNotHasKey('widget_cart_settings', $properties);
        $this->assertArrayNotHasKey('alma_enabled', $properties);
        $this->assertArrayNotHasKey('widget_cart_activated', $properties);
        $this->assertArrayNotHasKey('widget_product_activated', $properties);
        $this->assertArrayNotHasKey('used_fee_plans', $properties);
        $this->assertArrayNotHasKey('payment_methods_list', $properties);
        $this->assertArrayNotHasKey('payment_method_position', $properties);
        $this->assertArrayNotHasKey('in_page_activated', $properties);
        $this->assertArrayNotHasKey('excluded_categories', $properties);
        $this->assertArrayNotHasKey('specific_features', $properties);
        $this->assertArrayNotHasKey('country_restriction', $properties);
        $this->assertArrayNotHasKey('is_multisite', $properties);
        $this->assertArrayNotHasKey('custom_widget_css', $properties);
	}

	public function testGetPropertiesFiltersOutNullAndEmptyValues()
	{
		$data = [
			'alma_enabled' => true,
			'widget_cart_activated' => null,
			'widget_product_activated' => null,
			'used_fee_plans' => 'Plan B',
			'payment_methods_list' => null,
			'payment_method_position' => null,
			'in_page_activated' => false,
			'log_activated' => null,
			'excluded_categories' => ['category3'],
			'specific_features' => [],
			'country_restriction' => [],
			'is_multisite' => false,
			'custom_widget_css' => null,
		];

		$cmsFeatures = new CmsFeaturesDto($data);
		$properties = $cmsFeatures->toArray();

		$this->assertArrayHasKey('alma_enabled', $properties);
		$this->assertArrayNotHasKey('widget_cart_activated', $properties); // Should be filtered out (empty string)
		$this->assertArrayNotHasKey('widget_product_activated', $properties); // Should be filtered out (null)
		$this->assertArrayHasKey('used_fee_plans', $properties);
		$this->assertArrayNotHasKey('payment_methods_list', $properties); // Should be filtered out (null)
		$this->assertArrayNotHasKey('payment_method_position', $properties); // Should be filtered out (null)
		$this->assertArrayHasKey('in_page_activated', $properties);
		$this->assertArrayHasKey('excluded_categories', $properties);
		$this->assertArrayHasKey('specific_features', $properties);
		$this->assertArrayHasKey('country_restriction', $properties);
		$this->assertArrayHasKey('is_multisite', $properties);
		$this->assertArrayNotHasKey('custom_widget_css', $properties); // Should be filtered out (null)
	}

    public function testGetPropertiesFiltersOutWithEmptyData()
    {
        $data = [];

        $cmsFeatures = new CmsFeaturesDto($data);
        $properties = $cmsFeatures->toArray();

        $this->assertArrayNotHasKey('alma_enabled', $properties);
        $this->assertArrayNotHasKey('widget_cart_activated', $properties);
        $this->assertArrayNotHasKey('widget_product_activated', $properties);
        $this->assertArrayNotHasKey('used_fee_plans', $properties);
        $this->assertArrayNotHasKey('payment_methods_list', $properties);
        $this->assertArrayNotHasKey('payment_method_position', $properties);
        $this->assertArrayNotHasKey('in_page_activated', $properties);
        $this->assertArrayNotHasKey('excluded_categories', $properties);
        $this->assertArrayNotHasKey('specific_features', $properties);
        $this->assertArrayNotHasKey('country_restriction', $properties);
        $this->assertArrayNotHasKey('is_multisite', $properties);
        $this->assertArrayNotHasKey('custom_widget_css', $properties);
    }

    public function testWidgetSettingsAreExported()
    {
        $productSettings = [
            'format' => 'inline',
            'monochrome' => false,
            'hide_border' => true,
            'transition_delay' => -1,
            'hide_if_not_eligible' => false,
            'cards' => ['cb', 'visa'],
        ];
        $cartSettings = [
            'format' => 'standard',
            'monochrome' => true,
            'hide_border' => false,
            'transition_delay' => 5500,
            'hide_if_not_eligible' => true,
        ];

        $properties = (new CmsFeaturesDto([
            'widget_product_settings' => $productSettings,
            'widget_cart_same_as_product' => false,
            'widget_cart_settings' => $cartSettings,
        ]))->toArray();

        $this->assertSame($productSettings, $properties['widget_product_settings']);
        $this->assertFalse($properties['widget_cart_same_as_product']);
        $this->assertSame($cartSettings, $properties['widget_cart_settings']);
    }

    public function testWidgetSettingsKeepOnlyTheKnownSettings()
    {
        $properties = (new CmsFeaturesDto([
            'widget_product_settings' => [
                'format' => 'standard',
                'monochrome' => null,
                'cards' => [],
                'animation' => true,
            ],
        ]))->toArray();

        $this->assertSame(['format' => 'standard'], $properties['widget_product_settings']);
    }

    public function testWidgetSettingsWithNoKnownSettingAreLeftOut()
    {
        $properties = (new CmsFeaturesDto([
            'widget_product_settings' => [],
            'widget_cart_settings' => ['cards' => [], 'animation' => false],
        ]))->toArray();

        $this->assertArrayNotHasKey('widget_product_settings', $properties);
        $this->assertArrayNotHasKey('widget_cart_settings', $properties);
    }

    public function testWidgetSettingsThatAreNotAnArrayAreLeftOut()
    {
        $properties = (new CmsFeaturesDto([
            'widget_product_settings' => 'inline',
        ]))->toArray();

        $this->assertArrayNotHasKey('widget_product_settings', $properties);
    }
}
