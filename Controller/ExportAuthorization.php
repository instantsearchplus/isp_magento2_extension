<?php

namespace Autocompleteplus\Autosuggest\Controller;

/**
 * The key check and page-size bound shared by the catalog and category exports.
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is available through the world-wide-web at this URL:
 * http://opensource.org/licenses/osl-3.0.php
 *
 * @category Mage
 *
 * @package   Instantsearchplus
 * @author    Fast Simon <info@instantsearchplus.com>
 * @copyright 2026 Fast Simon (http://www.instantsearchplus.com)
 * @license   Open Software License (OSL 3.0)*
 * @link      http://opensource.org/licenses/osl-3.0.php
 */
trait ExportAuthorization
{
    /**
     * Bound a requested page size to 1..500. Fast Simon asks for 100 at most.
     *
     * @param mixed $count
     * @return int
     */
    public static function clampCount($count): int
    {
        return max(1, min(500, (int)$count));
    }

    /**
     * An empty 401 when the request does not carry the store's key, else null.
     *
     * @param \Autocompleteplus\Autosuggest\Helper\Api $apiHelper
     * @return \Magento\Framework\App\ResponseInterface|null
     */
    protected function refuseUnauthorized(\Autocompleteplus\Autosuggest\Helper\Api $apiHelper)
    {
        if ($apiHelper->isAuthorized($this->getRequest()->getParam('authentication_key'))) {
            return null;
        }

        $apiHelper->logUnauthorizedRequest($this->getRequest()->getFullActionName());
        $response = $this->getResponse();
        $response->setHttpResponseCode(401);
        $response->setBody('');

        return $response;
    }
}
