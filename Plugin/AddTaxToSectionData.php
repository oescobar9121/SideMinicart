<?php
/**
 * Copyright © 2023 - Osvaldo Escobar Arrieta
 * @author      Osvaldo Escobar Arrieta
 * @date        4/01/24, 10:00 PM
 * @category    OEscobar
 * @module      OEscobar/SideMinicart
 */

declare(strict_types=1);

namespace OEscobar\SideMinicart\Plugin;

use Magento\Checkout\Model\Session;
use Magento\Checkout\CustomerData\Cart;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\Locale\CurrencyInterface;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Psr\Log\LoggerInterface;

/**
 * Class AddTaxToSectionData
 * @package OEscobar\SideMinicart\Plugin
 */
class AddTaxToSectionData
{
    /**
     * @param Session $checkoutSession
     * @param StoreManagerInterface $storeManager
     * @param CurrencyInterface $currency
     * @param PriceCurrencyInterface $priceCurrency
     * @param LoggerInterface $logger
     */
    public function __construct(
        private Session $checkoutSession,
        private StoreManagerInterface $storeManager,
        private CurrencyInterface $currency,
        private PriceCurrencyInterface $priceCurrency,
        protected LoggerInterface $logger
    ) {}

    /**
     * @param Cart $subject
     * @param array $result
     * @return array
     * @throws NoSuchEntityException
     * @throws LocalizedException
     */
    public function afterGetSectionData(Cart $subject, $result): array
    {
        $quote = $this->checkoutSession->getQuote();
        $amount = 0;

        foreach ($quote->getAllVisibleItems() as $quoteItem) {
            $amount += $quoteItem->getTaxAmount();
        }

        $result['tax'] = $this->formatPrice($amount);

        return $result;
    }

    /**
     * Format Price
     *
     * @param float $amount
     * @return string
     * @throws NoSuchEntityException
     */
    public function formatPrice(float $amount): string
    {
        // Check if there is currently a store set
        if ($this->storeManager->hasSingleStore()) {
            $currencyCode = $this->storeManager->getStore()->getBaseCurrencyCode();

            return $this->priceCurrency->format(
                $amount,
                true,
                PriceCurrencyInterface::DEFAULT_PRECISION,
                $currencyCode
            );
        } else {
            return $this->priceCurrency->format(
                $amount
            );
        }
    }
}
