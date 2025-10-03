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

namespace Fitchs\Extrafee\Block\Adminhtml\Extrafee\Edit;

class Tabs extends \Magento\Backend\Block\Widget\Tabs
{
    /**
     * Init tab
     *
     * @return void
     */
    protected function _construct()
    {
        parent::_construct();
        $this->setId('fitchs_extrafee_tabs');
        $this->setDestElementId('edit_form');
        $this->setTitle(__('Extra Fee Conditions'));
    }
}
