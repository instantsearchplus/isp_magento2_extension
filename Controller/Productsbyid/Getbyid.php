<?php

namespace Autocompleteplus\Autosuggest\Controller\Productsbyid;

use Autocompleteplus\Autosuggest\Helper\Product\Xml\Generator;

class Getbyid extends \Autocompleteplus\Autosuggest\Controller\Productsbyid
{
    /**
     * @var \Magento\Framework\Controller\Result\JsonFactory
     */
    protected $resultJsonFactory;

    /**
     * @var \Autocompleteplus\Autosuggest\Helper\Product\Xml\Generator
     */
    protected $xmlGenerator;

    /**
     * @var \Magento\Framework\App\ResponseInterface
     */
    protected $responseInterface;

    /**
     * @var \Autocompleteplus\Autosuggest\Helper\Api
     */
    protected $apiHelper;

    public function __construct(
        \Magento\Framework\App\Action\Context $context,
        \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory,
        \Autocompleteplus\Autosuggest\Helper\Product\Xml\Generator $xmlGenerator,
        \Autocompleteplus\Autosuggest\Helper\Api $apiHelper
    ) {
        $this->apiHelper = $apiHelper;
        $this->resultJsonFactory = $resultJsonFactory;
        $this->xmlGenerator = $xmlGenerator;
        $this->responseInterface = $context->getResponse();
        parent::__construct($context);
    }

    public function execute()
    {
        if ($refusal = $this->refuseUnauthorized($this->apiHelper)) {
            return $refusal;
        }

        $request = $this->getRequest();
        $storeId = $request->getParam('store', 1);
        $id = $request->getParam('id', 1);
        $stripTags = boolval($request->getParam('strip_tags', 0));
        $includeImages = boolval($request->getParam('include_images', 0));
        $imagesWidth = Generator::sanitizeImagesWidth($request->getParam('images_width'));

        if (!$id) {
            $returnArr = [
                'status' => self::STATUS_FAILURE,
                'error_code' => self::MISSING_PARAMETER,
                'error_details' => __('The "id" parameter is mandatory'),
            ];
            $result = $this->resultJsonFactory->create();
            return $result->setData($returnArr);
        }

        $productIds = explode(',', $id);
        $xml = $this->xmlGenerator->renderCatalogByIds($productIds, $storeId, $stripTags, $includeImages, $imagesWidth);
        $this->responseInterface->setHeader('Content-type', 'text/xml');
        $this->responseInterface->setBody($xml);
    }
}
