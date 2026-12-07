<?php

namespace Autocompleteplus\Autosuggest\Controller\Products;

use Autocompleteplus\Autosuggest\Helper\Product\Xml\Generator;

/**
 * Sendupdated
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is available through the world-wide-web at this URL:
 * http://opensource.org/licenses/osl-3.0.php
 *
 * PHP version 5
 *
 * @category Mage
 *
 * @package   Instantsearchplus
 * @author    Fast Simon <info@instantsearchplus.com>
 * @copyright 2017 Fast Simon (http://www.instantsearchplus.com)
 * @license   Open Software License (OSL 3.0)*
 * @link      http://opensource.org/licenses/osl-3.0.php
 */
class Sendupdated extends \Autocompleteplus\Autosuggest\Controller\Products
{
    /**
     * @var \Autocompleteplus\Autosuggest\Helper\Product\Xml\Generator
     */
    protected $xmlGenerator;

    /**
     * @var \Magento\Framework\Stdlib\DateTime\DateTime
     */
    protected $date;

    protected $response;

    /**
     * @var \Autocompleteplus\Autosuggest\Helper\Api
     */
    protected $apiHelper;

    /**
     * Sendupdated constructor.
     *
     * @param \Magento\Framework\App\Action\Context                      $context
     * @param \Autocompleteplus\Autosuggest\Helper\Product\Xml\Generator $xmlGenerator
     * @param \Magento\Framework\Stdlib\DateTime\DateTime                $date
     */
    public function __construct(
        \Magento\Framework\App\Action\Context $context,
        \Autocompleteplus\Autosuggest\Helper\Product\Xml\Generator $xmlGenerator,
        \Magento\Framework\Stdlib\DateTime\DateTime $date,
        \Autocompleteplus\Autosuggest\Helper\Api $apiHelper
    ) {
        $this->xmlGenerator = $xmlGenerator;
        $this->apiHelper = $apiHelper;
        $this->date = $date;
        $this->response = $context->getResponse();
        parent::__construct($context);
    }

    /**
     * Method execute
     *
     * @return \Magento\Framework\App\ResponseInterface|void
     */
    public function execute()
    {
        if ($refusal = $this->refuseUnauthorized($this->apiHelper)) {
            return $refusal;
        }

        $count = self::clampCount($this->getRequest()->getParam('count', 100));
        $storeId = $this->getRequest()->getParam('store_id', 1);
        $from = $this->getRequest()->getParam('from');
        $to = $this->getRequest()->getParam('to', false);
        $page = $this->getRequest()->getParam('page', 1);
        $send_oos = $this->getRequest()->getParam('send_oos', false);
        $send_oos = boolval($send_oos);
        $stripTags = boolval($this->getRequest()->getParam('strip_tags', 0));
        $includeImages = boolval($this->getRequest()->getParam('include_images', 0));
        $imagesWidth = Generator::sanitizeImagesWidth($this->getRequest()->getParam('images_width'));

        $this->xmlGenerator->checkCachedAttrValues($storeId);
        $catalogXml = $this->xmlGenerator
            ->renderUpdatesCatalogXml($count, $storeId, $from, $to, $page, $send_oos, $stripTags, $includeImages, $imagesWidth);

        $this->response->setHeader('Content-type', 'text/xml');
        $this->response->setBody($catalogXml);
    }
}
