<?php

namespace Tests;

use Html\Exceptions\HtmlException;
use Html\Models\Element;
use Html\Models\HtmlElement;

class HtmlElementTest extends TestCase
{
    public function testToString(): void
    {
        $expectedString = <<<HTML
        <!doctype html>
        <html />

        HTML;

        $html = new HtmlElement();

        $string = $html->toString();

        $this->assertEquals($expectedString, $string);
    }

    public function testToStringFullExample(): void
    {
        $expectedString = <<<HTML
        <!doctype html>
        <html lang="en">
            <head>
                <meta charset="utf-8" />
                <title>Full example</title>
            </head>
            <body>
                <p>Hello World!</p>
            </body>
        </html>

        HTML;

        $html = new HtmlElement();
        $html->addAttribute('lang', 'en');

        $head = new Element('head');
        $html->addChild($head);

        $meta = new Element('meta');
        $meta->addAttribute('charset', 'utf-8');
        $head->addChild($meta);

        $title = new Element('title', 'Full example');
        $head->addChild($title);

        $body = new Element('body');
        $html->addChild($body);

        $p = new Element('p', 'Hello World!');
        $body->addChild($p);

        $string = $html->toString();

        $this->assertEquals($expectedString, $string);
    }

    public function testToStringInvalidDepth(): void
    {
        $this->expectException(HtmlException::class);
        $this->expectExceptionMessage('The depth must be equal to 0.');

        $html = new HtmlElement();

        $html->toString(-1);
    }
}
