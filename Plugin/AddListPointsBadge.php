<?php
/**
 * Copyright © Mage2Expert. All rights reserved.
 */
declare(strict_types=1);

namespace Mage2Expert\HyvaCompatRewardPoints\Plugin;

use Hyva\Theme\ViewModel\ProductListItem;
use Mage2Expert\RewardPoints\Block\Catalog\Product\ListPoints;
use Magento\Catalog\Model\Product;
use Magento\Framework\View\Element\BlockFactory;

/**
 * Adds the base module's "Earn X Points" badge after the price in Hyvä product lists.
 */
class AddListPointsBadge
{
    /**
     * @var ListPoints|null
     */
    private ?ListPoints $pointsBlock = null;

    /**
     * @param BlockFactory $blockFactory
     */
    public function __construct(private readonly BlockFactory $blockFactory)
    {
    }

    /**
     * Append the badge rendered by the base module's ListPoints block.
     *
     * @param ProductListItem $subject
     * @param mixed $result
     * @param Product $product
     * @return mixed
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function afterGetProductPriceHtml(ProductListItem $subject, $result, Product $product)
    {
        if (!is_string($result)) {
            return $result;
        }

        if ($this->pointsBlock === null) {
            $this->pointsBlock = $this->blockFactory->createBlock(ListPoints::class);
        }
        $this->pointsBlock->setData('product', $product);

        return $this->pointsBlock->canShow() ? $result . $this->pointsBlock->toHtml() : $result;
    }
}
