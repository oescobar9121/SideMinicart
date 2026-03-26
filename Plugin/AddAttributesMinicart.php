<?php

/**
 * @author      Osvaldo Escobar Arrieta
 * @category    OEscobar
 * @package     OEscobar_SideMinicart
 * @copyright   Copyright (c) 2023 Osvaldo Escobar Arrieta ()
 */

declare(strict_types=1);

namespace OEscobar\SideMinicart\Plugin;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Checkout\CustomerData\DefaultItem;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Pricing\Helper\Data as PriceHelper;
use Psr\Log\LoggerInterface;

/**
 * Class AddAttributesMinicart
 */
class AddAttributesMinicart
{

    /**
     * @param ProductRepositoryInterface $productRepository
     * @param PriceHelper $priceHelper
     * @param LoggerInterface $logger
     */
    public function __construct(
        private ProductRepositoryInterface $productRepository,
        private PriceHelper $priceHelper,
        private LoggerInterface $logger
    ) {}

    /**
     * After plugin for modifying item data in the cart.
     *
     * @param DefaultItem $subject
     * @param mixed $result
     * @return array
     */
    public function afterGetItemData(
        DefaultItem $subject,
                    $result
    )
    {
        try {
            $product = $this->productRepository->get($result['product_sku']);
            return array_merge(
                [
                    'manufacturer' => $product->getAttributeText('manufacturer'),
                    'regular_price' => $this->priceHelper->currency($product->getPrice(), true, false),
                    'special_price_value' => $product->getPriceInfo()->getPrice('special_price')->getValue(),
                ],
                $result
            );
        } catch (\Exception $e) {
            $this->logger->error('Error in afterGetItemData: ' . $e->getMessage());
            return $result;
        }
    }
}
