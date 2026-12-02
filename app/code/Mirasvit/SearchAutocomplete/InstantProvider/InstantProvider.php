<?php
/**
 * Mirasvit
 *
 * This source file is subject to the Mirasvit Software License, which is available at https://mirasvit.com/license/.
 * Do not edit or add to this file if you wish to upgrade the to newer versions in the future.
 * If you wish to customize this module for your needs.
 * Please refer to http://www.magentocommerce.com for more information.
 *
 * @category  Mirasvit
 * @package   mirasvit/module-search-ultimate
 * @version   2.4.2
 * @copyright Copyright (C) 2025 Mirasvit (https://mirasvit.com/)
 */


declare(strict_types=1);

namespace Mirasvit\SearchAutocomplete\InstantProvider;

if (php_sapi_name() === 'cli') {
    return;
}
$configFile = dirname(__DIR__, 4) . '/etc/instant.json';

if (stripos(__DIR__, 'vendor') !== false) {
    $configFile = dirname(__DIR__, 6) . '/app/etc/instant.json';
}

if (!file_exists($configFile)) {
    return;
}
$config = json_decode(file_get_contents($configFile), true);

if (!isset($config['0/instant']) || !$config['0/instant']) {
    return;
}

use Magento\Framework\Serialize\Serializer\Json;
use Mirasvit\Core\Service\CompatibilityService;
use Mirasvit\Search\Api\Data\QueryConfigProviderInterface;
use Mirasvit\Search\Service\QueryService;
use Mirasvit\SearchAutocomplete\Model\ConfigProvider as SearchConfigProvider;
use Mirasvit\SearchElastic\InstantProvider\EngineProvider as ElasticEngineProvider;
use Mirasvit\SearchSphinx\InstantProvider\EngineProvider as SphinxEngineProvider;

class InstantProvider
{
    protected $queryService;

    protected $configProvider;

    protected $serializer;

    private   $queryText;

    private   $misspell = [];

    private   $startTime;

    public function __construct(
        QueryService                 $queryService,
        QueryConfigProviderInterface $configProvider,
        Json                         $serializer
    ) {
        $this->startTime      = microtime(true);
        $this->queryService   = $queryService;
        $this->configProvider = $configProvider;
        $this->serializer     = $serializer;
    }

    public function process(): ?string
    {
        if (empty($this->getQueryText())) {
            return null;
        }

        $this->configProvider->setStoreId($this->getStoreId());

        $engineProviders = [
            'elasticsearch5' => new ElasticEngineProvider($this->queryService, $this->configProvider, new Json()),
            'elasticsearch6' => new ElasticEngineProvider($this->queryService, $this->configProvider, new Json()),
            'elasticsearch7' => new ElasticEngineProvider($this->queryService, $this->configProvider, new Json()),
            'elasticsearch8' => new ElasticEngineProvider($this->queryService, $this->configProvider, new Json()),
            'opensearch'     => new ElasticEngineProvider($this->queryService, $this->configProvider, new Json()),
            'sphinx'         => new SphinxEngineProvider($this->queryService, $this->configProvider, new Json()),
        ];

        $searchEngine = $this->configProvider->getEngine();

        if (!isset($engineProviders[$searchEngine])) {
            return null;
        }

        $indexesResult = [];
        $totalItems    = 0;
        $indexes       = $this->configProvider->getIndexes();
        foreach ($indexes as $indexIdentifier) {
            if ($indexIdentifier === 'mst_misspell_index') {
                continue;
            }
            if ($indexIdentifier === 'catalogsearch_fulltext') {
                $indexIdentifier = 'magento_catalog_product';
            }

            $results = $engineProviders[$searchEngine]->getResults($indexIdentifier);

            $buckets = $this->configProvider->getLayeredNavigationPosition() !== SearchConfigProvider::DISABLE
                ? $results['buckets']
                : [];

            foreach ($results['items'] as $key => $item) {
                if (isset($item['price']) && isset($item['price'][$this->getCurrency()])) {
                    $results['items'][$key]['price'] = $item['price'][$this->getCurrency()];
                }
            }

            $misspellText    = isset($results['misspell'][$indexIdentifier]) ? $results['misspell'][$indexIdentifier] : '';
            $corrected       = $results['corrected'];
            $indexesResult[] = [
                'identifier'    => $indexIdentifier === 'catalogsearch_fulltext'
                    ? 'magento_catalog_product'
                    : $indexIdentifier,
                'isShowTotals'  => true,
                'position'      => $this->configProvider->getIndexPosition($indexIdentifier),
                'title'         => $this->configProvider->getIndexTitle($indexIdentifier),
                'isMisspell'    => $this->configProvider->showMisspellNoticeAutocomplete() && $misspellText,
                'textMisspell'  => sprintf($this->configProvider->getTextMisspell(), $misspellText),
                'textCorrected' => sprintf($this->configProvider->getTextCorrected(), $corrected),
                'totalItems'    => $results['totalItems'],
                'items'         => $results['items'],
                'buckets'       => $buckets,
                'pages'         => $this->getPaginationData($results['totalItems']),
                'isNewRequest'  => $this->getParam('filters') === null,
            ];

            $totalItems += $results['totalItems'];
        }

        $queryText = $this->getQueryText();
        $result    = [
            'direct'     => true,
            'time'       => microtime(true) - $this->startTime,
            'query'      => $this->getQueryText(),
            'totalItems' => $totalItems,
            'indexes'    => $indexesResult,
            'noResults'  => $totalItems === 0,
            'textEmpty'  => sprintf($this->configProvider->getTextEmpty(), $queryText),
            'textAll'    => sprintf($this->configProvider->getTextAll(), $totalItems),
            'urlAll'     => $this->configProvider->getUrlAll() . $queryText,
        ];

        return json_encode($result, JSON_PRETTY_PRINT);
    }

    protected function getQueryText(): string
    {
        if (empty($this->queryText)) {
            $this->queryText = (string)$this->getParam('q');
        }

        return $this->queryText;
    }

    protected function getOriginalQuery(): string
    {
        return (string)$this->getParam('q');
    }

    protected function setQueryText(string $queryText): void
    {
        $this->queryText = $queryText;
    }

    protected function setMisspellInfo(string $indexIdentifier, string $queryText): void
    {
        $this->misspell = [
            $indexIdentifier => $queryText,
        ];
    }

    protected function getMisspellInfo(): array
    {
        return $this->misspell;
    }

    protected function getPageNum(): int
    {
        $p = (int)$this->getParam('p');

        return $p <= 0 ? 1 : $p;
    }

    protected function getCategoryId(): ?int
    {
        $id = (int)$this->getParam('cat');

        return $id > 0 ? $id : null;
    }

    protected function getBuckets(): array
    {
        return $this->configProvider->getAvailableBuckets();
    }

    protected function getFrom(string $indexIdentifier): int
    {
        $from = 0;
        if ($indexIdentifier === $this->getActiveIndex()) {
            $from = ($this->getPageNum() - 1) * $this->getLimit($indexIdentifier);
        }

        return $from;
    }

    protected function getLimit(string $indexIdentifier): int
    {
        return $this->getParam('limit') !== null
            ? (int)$this->getParam('limit')
            : $this->configProvider->getLimit($indexIdentifier);
    }

    protected function getCurrency(): string
    {
        return (string)$this->getParam('currency');
    }

    protected function escape(string $value): string
    {
        $pattern = '/(\+|-|\/|&&|\|\||!|\(|\)|\{|}|\[|]|\^|"|~|\*|\?|:|\\\)/';
        $replace = '\\\$1';

        return preg_replace($pattern, $replace, $value);
    }

    protected function getStoreId(): int
    {
        return (int)$this->getParam('store_id');
    }

    protected function isDebug(): bool
    {
        return (bool)$this->getParam('debug');
    }

    private function getParam(string $param)
    {
        if (filter_input(INPUT_GET, $param) !== null) {
            return filter_input(INPUT_GET, $param);
        }

        return null;
    }

    private function getActiveIndex(): string
    {
        return $this->getParam('index') !== null
            ? (string)$this->getParam('index')
            : 'magento_catalog_product';
    }

    private function getPaginationData(int $resultsQTY): array
    {
        $pagesQty = ceil($resultsQTY / $this->configProvider->getProductsPerPage());
        if ($pagesQty === 1.) {
            return [];
        }
        $pages       = [];
        $currentPage = $this->getPageNum();
        for ($i = 1; $i <= $pagesQty; $i++) {
            $pages[] = ['isActive' => $i === $currentPage, 'label' => $i];
        }

        return $pages;
    }

    protected function getCustomerGroupId(): int
    {
        return (int)$this->getParam('customer_group_id');
    }
}

$configProvider = new ConfigProvider($config);
$queryService   = new QueryService(new Json(), $configProvider);
$provider       = new InstantProvider($queryService, $configProvider, new Json());
$html           = $provider->process();

/** mp comment start */
if (!CompatibilityService::isMarketplace()) {
    if ($html) {
        // @codingStandardsIgnoreStart

        header('Content-Type: application/json');
        echo $html;
        exit;
        // @codingStandardsIgnoreEnd
    }
}
/** mp comment end */
