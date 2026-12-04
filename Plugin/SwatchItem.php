<?php
namespace Clockworkgeek\Unsticky\Plugin;

use Magento\Swatches\Block\LayeredNavigation\RenderLayered;

/**
 * Obfuscate URL by encoding with base64
 *
 * @author Daniel Deady <daniel@clockworkgeek.com>
 */
class SwatchItem
{

    /**
     * Encode web addresses only
     *
     * @param RenderLayered $subject
     * @param string $url
     * @return string
     */
    public function afterBuildUrl(object $subject, string $url): string
    {
        return preg_replace_callback('#https?://.*#A', function($matches) {
            return 'base64:'.base64_encode($matches[0]);
        }, $url);
    }

}
