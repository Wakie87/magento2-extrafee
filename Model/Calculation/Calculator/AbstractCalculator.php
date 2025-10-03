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

use Fitchs\Extrafee\Helper\Data as FeeHelper;

abstract class AbstractCalculator implements CalculatorInterface
{
    /**
     * @var FeeHelper
     */
    protected $_helper;

    /**
     * AbstractCalculation constructor.
     *
     * @param FeeHelper $helper
     */
    public function __construct(FeeHelper $helper)
    {
        $this->_helper = $helper;
    }
}
