<?php

/**
 * Copyright © 2023 - Osvaldo Escobar Arrieta
 * @author      Osvaldo Escobar Arrieta
 * @date        10/11/23, 05:00 PM
 * @category    OEscobar
 * @module      OEscobar/SideMinicart
 */

declare(strict_types=1);

namespace OEscobar\SideMinicart\Plugin;

use Magento\Checkout\CustomerData\Cart;
use Magento\Checkout\Helper\Data as CheckoutHelper;
use Magento\Checkout\Model\Session as CheckoutSession;
use OEscobar\SideMinicart\Model\Config as SideMinicartConfig;
use Psr\Log\LoggerInterface;

/**
 * Class CartPlugin
 */
class CartPlugin
{
    /**
     * Constructor.
     *
     * @param CheckoutHelper $checkoutHelper
     * @param CheckoutSession $checkoutSession
     * @param SideMinicartConfig $sideMinicartConfig
     * @param LoggerInterface $logger
     */
    public function __construct(
        private CheckoutHelper $checkoutHelper,
        private CheckoutSession $checkoutSession,
        private SideMinicartConfig $sideMinicartConfig,
        private LoggerInterface $logger
    ) {}

    /**
     * Modify cart data.
     *
     * @param Cart $subject
     * @param array $result
     */
    public function afterGetSectionData(Cart $subject, array $result): array
    {
        if ($this->sideMinicartConfig->isShowGrandTotalEnabled()) {
            try {
                $quote = $this->checkoutSession->getQuote();
                $grandTotal = $quote->getGrandTotal();
                $grandTotalFormatted = $this->checkoutHelper->formatPrice($grandTotal);
                $result['grand_total'] = $grandTotalFormatted;
            } catch (\Exception $e) {
                $this->logger->error('An error has occurred while trying to modify cart customer data: ' . $e->getMessage());
            }
        }

        return $result;
    }
}
