<?php

namespace Autocompleteplus\Autosuggest\Controller\Adminhtml\Install;

use \Magento\Store\Model\ScopeInterface;

class Run extends \Autocompleteplus\Autosuggest\Controller\Adminhtml\Install
{
    /**
     * Get product version
     *
     * @return string
     */
    public function getMagentoVersion()
    {
        return $this->productMetadata->getVersion();
    }

    public function execute()
    {

        $result = $this->resultRedirectFactory->create();
        $params =
            [
                'site'       => $this->scopeConfig->getValue(
                    'web/unsecure/base_url',
                    ScopeInterface::SCOPE_STORE
                ),
                'email'      => $this->scopeConfig->getValue(
                    'trans_email/ident_support/email',
                    ScopeInterface::SCOPE_STORE
                ),
                'f'          => $this->helper->getVersion(),
                'multistore' => json_encode($this->helper->getMultiStoreData()),
            ];

        $apiRequest = $this->api;
        $apiRequest->setUrl($apiRequest->getApiEndpoint() . '/install');
        $apiRequest->setRequestType(\Laminas\Http\Request::METHOD_POST);
        // No stored uuid or key: on a copy of production's database (a staging clone), they would prove
        // production's group and move it to this copy's URL. The setup patch sends them instead.
        $response = $apiRequest->buildRequest($params);

        if ($responseData = json_decode($response->getBody())) {
            if (!$this->api->applyInstallResponse($responseData)) {
                $this->api->sendError('Adminhtml/Install/Run | Could not get license string. responseData=' . json_encode($responseData));
                $this->messageManager->addError(__('Something went wrong when trying to install Fast Simon'));
                $result->setPath('adminhtml/dashboard/index');
                return $result;
            }

            $this->messageManager->addSuccess(__('Fast Simon successfully installed!'));
        } else {
            $this->api->sendError('Adminhtml/Install/Run | Invalid response. responseBody=' . json_encode($response->getBody()));
            $this->messageManager->addError(__('Something went wrong when trying to install Fast Simon'));
        }

        $result->setPath('adminhtml/dashboard/index');

        return $result;
    }
}
