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

namespace Fitchs\Extrafee\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;

class AddExtrafeeItem implements ObserverInterface
{
    /**
     * @var CheckoutSession
     */
    private $checkoutSession;

    /**
     * AddExtrafeeItem constructor.
     * @param CheckoutSession $checkoutSession
     */
    public function __construct(CheckoutSession $checkoutSession)
    {
        $this->checkoutSession = $checkoutSession;
    }

    /**
     * Add custom amount as custom item to payment cart totals
     *
     * @param Observer $observer
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function execute(Observer $observer)
    {
        $cart = $observer->getCart();
        $quote = $this->checkoutSession->getQuote();
        $cart->addCustomItem(__('Extra Fee'), 1, $quote->getBaseFee(), 'extrafee');
    }
}
