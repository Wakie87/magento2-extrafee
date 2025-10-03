<?php
/**
 * Fitchs
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the fitchs.com.au license that is
 * available through the world-wide-web at this URL:
 * https://fitchs.com.au/end-user-license-agreement
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade this extension to newer
 * version in the future.
 *
 * @category    Fitchs
 * @package     Fitchs_Extrafee
 * @copyright   Copyright (c) Fitchs (https://fitchs.com.au/)
 * @license     https://fitchs.com.au/end-user-license-agreement
 */

namespace Fitchs\Extrafee\Model\Calculation\Calculator;

use Magento\Quote\Model\Quote;
use Magento\Quote\Model\Quote\Address\Total;

class PercentageCalculator extends AbstractCalculator
{
    /**
     * @inheritdoc
     */
    public function calculate(Total $total, Quote $quote)
    {
        $storeId = $quote->getStoreId();
        $fee = $this->_helper->getExtraFee($storeId);

        $subTotal = $total->getBaseSubtotal();

        if ($this->_helper->getIsIncludeShipping()) {
            $subTotal += $total->getBaseShippingAmount();
        }

        if ($this->_helper->getIsIncludeDiscount()) {
            $discount = 0;
            foreach ($quote->getAllItems() as $item) {
                $discount -= $item->getBaseDiscountAmount();
            }
            $subTotal += $discount;
        }

        return ($subTotal * $fee) / 100;
    }
}
