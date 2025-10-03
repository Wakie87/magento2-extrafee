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

namespace Fitchs\Extrafee\Model\Pdf;

use Magento\Sales\Model\Order\Pdf\Total\DefaultTotal;
use Magento\Tax\Helper\Data;
use Magento\Tax\Model\Calculation;
use Magento\Tax\Model\ResourceModel\Sales\Order\Tax\CollectionFactory;
use Fitchs\Extrafee\Helper\Data as FeeHelper;

class Fee extends DefaultTotal
{
    /**
     * @var FeeHelper
     */
    protected $helper;

    /**
     * Fee constructor.
     * @param Data $taxHelper
     * @param Calculation $taxCalculation
     * @param CollectionFactory $ordersFactory
     * @param FeeHelper $helper
     * @param array $data
     */
    public function __construct(
        Data $taxHelper,
        Calculation $taxCalculation,
        CollectionFactory $ordersFactory,
        FeeHelper $helper,
        array $data = []
    ) {
        $this->helper = $helper;
        parent::__construct(
            $taxHelper,
            $taxCalculation,
            $ordersFactory,
            $data
        );
    }

    /**
     * Add extra fee totals in sales PDF
     *
     * @return array
     */
    public function getTotalsForDisplay()
    {
        $totals = [];
        $fee = $this->getSource()->getFee();
        if ($fee != 0) {
            $feeTax = $this->getSource()->getFeeTax();
            $amount = $this->getOrder()->formatPriceTxt($fee);
            $amountInclTax = $this->getOrder()->formatPriceTxt($fee + $feeTax);
            $defaultLabel = $this->helper->getTitle();
            $fontSize = $this->getFontSize() ? $this->getFontSize() : 7;

            if ($this->helper->displayExclTax()) {
                $label = $defaultLabel;
                if ($this->helper->displaySuffix()) {
                    $label .= ' ' . __('(Excl. Tax)');
                }
                $totals[] = [
                    'amount' => $this->getAmountPrefix() . $amount,
                    'label' => $label . ':',
                    'font_size' => $fontSize
                ];
            }

            if ($this->helper->displayInclTax()) {
                $label = $defaultLabel;
                if ($this->helper->displaySuffix()) {
                    $label .= ' ' . __('(Incl. Tax)');
                }
                $totals[] = [
                    'amount' => $this->getAmountPrefix() . $amountInclTax,
                    'label' => $label . ':',
                    'font_size' => $fontSize
                ];
            }
        }

        return $totals;
    }
}
