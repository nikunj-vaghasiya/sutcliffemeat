<?php

declare(strict_types=1);

/**
 * @author Amasty Team
 * @copyright Copyright (c) Amasty (https://www.amasty.com)
 * @package Improved Layered Navigation GraphQl for Magento 2 (System)
 */

namespace Amasty\ShopbyGraphQl\Model\Attribute\Options;

class OptionsProvider
{
    /**
     * [
     *  'filer_code' => ['option_1', ...],
     *  ...
     * ]
     * @var array
     */
    private $options;

    public function __construct(array $options)
    {
        $this->options = $options;
    }

    /**
     * @return string[]
     */
    public function getOptions(string $filterCode): array
    {
        return $this->options[$filterCode] ?? [];
    }

    /**
     * @return string[]
     */
    public function getAvailableFilterCodes(): array
    {
        return array_keys($this->options);
    }
}
