<?php
/**
 * Copyright © Mage2Expert. All rights reserved.
 */
declare(strict_types=1);

namespace Mage2Expert\HyvaCompatRewardPoints\Plugin;

use Hyva\Theme\ViewModel\StoreConfig;

/**
 * Hyvä orders cart totals by "sales/totals_sort" keyed by total code, and unknown codes sort first.
 * The reward points total code is "mage2expert_reward_discount", while the base module configures
 * its sort order as "reward_points" (the Luma name). Reuse that value for Hyvä. Only Hyvä templates
 * use this view model, so Luma is not affected.
 */
class RewardTotalSortOrder
{
    private const TOTAL_CODE = 'mage2expert_reward_discount';
    private const LUMA_CODE = 'reward_points';
    private const DEFAULT_SORT = 25;

    /**
     * Add the reward points total to the totals sort configuration.
     *
     * @param StoreConfig $subject
     * @param mixed $result
     * @param mixed $path
     * @return mixed
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function afterGetStoreConfig(StoreConfig $subject, $result, $path)
    {
        if ($path === 'sales/totals_sort' && is_array($result) && !isset($result[self::TOTAL_CODE])) {
            $result[self::TOTAL_CODE] = $result[self::LUMA_CODE] ?? self::DEFAULT_SORT;
        }

        return $result;
    }
}
