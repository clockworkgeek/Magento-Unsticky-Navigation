<?php
namespace Clockworkgeek\Unsticky\Plugin;

use Magento\Catalog\Model\Layer\Filter\Item;

/**
 * Obfuscate URL by encoding with base64
 *
 * @author Daniel Deady <daniel@clockworkgeek.com>
 */
class FilterItem
{

    /**
     * Encode web addresses only
     *
     * @param Item $item
     * @param string $url
     * @return string
     */
    public function afterGetUrl(object $item, string $url): string
    {
        return preg_replace_callback('#https?://.*#A', function($matches) {
            return 'base64:'.base64_encode($matches[0]);
        }, $url);
    }

}
