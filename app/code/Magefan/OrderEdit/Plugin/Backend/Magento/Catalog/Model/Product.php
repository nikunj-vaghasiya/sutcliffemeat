<?php
/**
 * Copyright © Magefan (support@magefan.com). All rights reserved.
 * Please visit Magefan.com for license details (https://magefan.com/end-user-license-agreement).
 */
declare(strict_types=1);

namespace Magefan\OrderEdit\Plugin\Backend\Magento\Catalog\Model;

use Magento\Catalog\Model\Product as Subject;
use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Framework\App\RequestInterface;

class Product
{
    /**
     * @var RequestInterface
     */
    protected $request;

    /**
     * @param RequestInterface $request
     */
    public function __construct(
        RequestInterface $request
    ) {
        $this->request = $request;
    }

    public function afterGetStatus(Subject $subject, $result) {
        if ('mforderedit' === $this->request->getModuleName()) {
            return Status::STATUS_ENABLED;
        }

        return $result;
    }
}
