## Rationale

Magento's Layered Navigation adds parameters to category URLs.
So `/category.html` may lead to `/category.html?color=red` and `/category.html?color=blue`
and `/category.html?color=blue,red` and `/category.html?color=red,blue` and so on...
Web crawlers/spiders pick up on these and follow the links, even if `rel="nofollow"` is suggested,
and those lead to virtually endless combinations of uncached pages.
Being uncached they cause the server much more work to keep serving.

The kind of bots in question rarely follow [robots.txt](https://www.robotstxt.org/robotstxt.html),
and the standard does not have a way to disallow query parameters.
Furthermore the filtered results are often quite similar which isn't helping the bots at all.
In fact search engines negatively rank too much similar content so it hurts SEO too.

## Workaround

This extension obfuscates category URLs that contain filters so that bots do not see them.
Instead they will see product URLs as higher priority for indexing.

The correct URLs are restored right before they are needed in hyperlinks.
This works with Luma and Hyvä based themes.

## Installation

First install the extension with,

```
composer require clockworkgeek/magento-unsticky-navigation
```

Then activate the extension with,

```
bin/magento setup:upgrade
```

Confirm the extension is working by opening a category page, then viewing page source (Ctrl+U in most browsers).
The source HTML should include links that start with `base64:` (search with Ctrl+F in most browsers).
Now on the category page itself hover your mouse cursor over a layered navigation filter and see what URL is previewed.
It should be succssfully decoded back to a normal address starting with `https://`.
