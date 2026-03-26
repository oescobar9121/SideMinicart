<?php

/**
 * Copyright © 2024 - Osvaldo Escobar Arrieta
 * @author      Osvaldo Escobar Arrieta
 * @date        26/01/24, 05:00 PM
 * @category    OEscobar
 * @module      OEscobar/SideMinicart
 */

declare(strict_types=1);

namespace OEscobar\SideMinicart\ViewModel;

use Magento\Framework\View\Element\Block\ArgumentInterface;
use OEscobar\SideMinicart\Model\Config as SideMinicartConfig;

/**
 * Class SideMinicartViewModel
 */
class SideMinicartViewModel implements ArgumentInterface
{
    /**
     * Constructor.
     * 
     * @param SideMinicartConfig $sideMinicartConfig
     */
    public function __construct(
        private SideMinicartConfig $sideMinicartConfig
    ) {}


    /**
     * Determines if the "Show Subtotal" config is enabled.
     *
     * @return bool Returns true if the "Show Subtotal" config is enabled, false otherwise.
     */
    public function isShowSubtotalEnabled(): bool
    {
        return $this->sideMinicartConfig->isShowSubtotalEnabled();
    }

    /**
     * Determines if the "Show Grand Total" config is enabled.
     *
     * @return bool Returns true if the "Show Grand Total" config is enabled, false otherwise.
     */
    public function isShowGrandTotalEnabled(): bool
    {
        return $this->sideMinicartConfig->isShowGrandTotalEnabled();
    }

    /**
     * Modifies the JavaScript layout configuration for the minicart component
     * To set the "Show Subtotal" and "Show Grand Total" configs.
     *
     * @param string $jsLayoutConfigurationString The JSON string of the JavaScript layout configuration for the minicart component.
     *
     * @return string The modified or unmodified JSON string of the JavaScript layout configuration.
     * 
     */
    public function addConfigToJsLayout(string $jsLayoutConfigurationString): string
    {
        $isShowSubtotalEnabled = $this->isShowSubtotalEnabled();
        $isShowGrandTotalEnabled = $this->isShowGrandTotalEnabled();

        if (!$isShowSubtotalEnabled && !$isShowGrandTotalEnabled) {
            return $jsLayoutConfigurationString;
        }

        $jsLayout = json_decode($jsLayoutConfigurationString, true) ?? [];
        $minicartComponent = &$jsLayout['components']['minicart_content'] ?? null;

        if (!isset($minicartComponent)) {
            return $jsLayoutConfigurationString;
        }

        $minicartComponent['isShowSubtotalEnabled'] = $isShowSubtotalEnabled;
        $minicartComponent['isShowGrandTotalEnabled'] = $isShowGrandTotalEnabled;

        return json_encode($jsLayout);
    }
}
