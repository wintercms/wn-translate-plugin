<?php

namespace Winter\Translate\Tests\Unit\Classes;

use Winter\Translate\Classes\MLStaticPage;
use Winter\Translate\Tests\TranslatePluginTestCase;

class MLStaticPageTest extends TranslatePluginTestCase
{
    public function testPlaceholdersAreReadAsWritten(): void
    {
        if (!method_exists(\Winter\Pages\Classes\Page::class, 'parsePlaceholders')) {
            $this->markTestSkipped('Requires a Winter.Pages version with Page::parsePlaceholders()');
        }

        $page = new MLStaticPage;
        $page->code = "{% put sidebar %}\n<p>Contact us</p>\n{% endput %}\n\n"
            . "{% put cta %}\n<p>Write {{ page.title }} to show the title.</p>\n{% endput %}";

        $this->assertSame([
            'sidebar' => '<p>Contact us</p>',
            'cta' => '<p>Write {{ page.title }} to show the title.</p>',
        ], $page->placeholders);
    }
}
