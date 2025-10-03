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

namespace Fitchs\Extrafee\Block\Adminhtml\System\Config;

use Magento\Config\Block\System\Config\Form\Fieldset;
use Magento\Framework\Data\Form\Element\AbstractElement;

class Info extends Fieldset
{
    /**
     * Render fieldset html
     *
     * @param AbstractElement $element
     * @return string
     */
    public function render(AbstractElement $element)
    {
        //@codingStandardsIgnoreStart
        $html = '<div class="fitchs-info" style="margin-bottom: 20px;"><span class="message success">';
        $html .= 'Please check pro version <a target="_blank" href="https://marketplace.magento.com/fitchs-module-extrafee-pro.html">Extra Fee Pro</a> to add multiple extra fees.';
        $html .= '</span></div>';
        return $html;
        // @codingStandardsIgnoreEnd
    }
}
