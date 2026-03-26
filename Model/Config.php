<?php

/**
 * Copyright © 2023 - Osvaldo Escobar Arrieta
 * @author      Osvaldo Escobar Arrieta
 * @date        10/11/23, 05:00 PM
 * @category    OEscobar
 * @module      OEscobar/SideMinicart
 */

declare(strict_types=1);

namespace OEscobar\SideMinicart\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Class Config
 */
class Config
{
    /**
     * General configuration path to get the side minicart configurations data
     */
    public const BASE_CONFIG_PATH = 'oescobar_sideminicart/';

    /**
     * Configuration path to determine if the "Show Subtotal" config is enabled.
     */
    public const IS_SHOW_SUBTOTAL_ENABLED_CONFIG_PATH = 'general/is_show_subtotal_enabled';

    /**
     * Configuration path to determine if the "Show Grand Total" config is enabled.
     */
    public const IS_SHOW_GRAND_TOTAL_ENABLED_CONFIG_PATH = 'general/is_show_grand_total_enabled';

    /**
     * Constructor.
     *
     * @param ScopeConfigInterface $scopeConfig
     * @param StoreManagerInterface $storeManager
     */
    public function __construct(
        private ScopeConfigInterface $scopeConfig,
        private StoreManagerInterface $storeManager
    ) {}

    /**
     * Determines if the "Show Subtotal" config is enabled.
     *
     * @return bool Returns true if the "Show Subtotal" config is enabled, false otherwise.
     */
    public function isShowSubtotalEnabled(): bool
    {
        return $this->hasConfigFlag(self::IS_SHOW_SUBTOTAL_ENABLED_CONFIG_PATH);
    }

    /**
     * Determines if the "Show Grand Total" config is enabled.
     *
     * @return bool Returns true if the "Show Grand Total" config is enabled, false otherwise.
     */
    public function isShowGrandTotalEnabled(): bool
    {
        return $this->hasConfigFlag(self::IS_SHOW_GRAND_TOTAL_ENABLED_CONFIG_PATH);
    }

    /**
     * Check if config flag is set
     *
     * @param string $specificConfigPath
     * @return bool
     */
    public function hasConfigFlag(string $specificConfigPath): bool
    {
        $path = self::BASE_CONFIG_PATH . $specificConfigPath;
        $storeId = $this->storeManager->getStore()->getId();

        return $this->scopeConfig->isSetFlag($path, ScopeInterface::SCOPE_STORE, $storeId);
    }
}
