<?php

namespace Tests;

use Html\Exceptions\HtmlException;
use Html\Models\Element;

class ElementTest extends TestCase
{
    public function testConstructInvalidName(): void
    {
        $this->expectException(HtmlException::class);
        $this->expectExceptionMessage('The name must only contain numbers, letters and dashes.');

        new Element('#');
    }

    public function testAddAttribute(): void
    {
        $expectedString = <<<HTML
        <html lang="en" />

        HTML;

        $html = new Element('html');
        $html->addAttribute('lang', 'en');

        $string = $html->toString();

        $this->assertEquals($expectedString, $string);
    }

    public function testAddAttributeInvalidName(): void
    {
        $this->expectException(HtmlException::class);
        $this->expectExceptionMessage('The name must only contain numbers, letters and dashes.');

        $html = new Element('html');
        $html->addAttribute('#', 'en');
    }

    public function testAddChild(): void
    {
        $expectedString = <<<HTML
        <html>
            <head />
        </html>

        HTML;

        $html = new Element('html');

        $head = new Element('head');
        $html->addChild($head);

        $string = $html->toString();

        $this->assertEquals($expectedString, $string);
    }

    public function testToString(): void
    {
        $expectedString = <<<HTML
        <html />

        HTML;

        $html = new Element('html');

        $string = $html->toString();

        $this->assertEquals($expectedString, $string);
    }

    public function testToStringWithValueAndConvertSpecialCharacters(): void
    {
        $expectedString = <<<HTML
        <html>&lt;head /&gt;</html>

        HTML;

        $html = new Element('html', '<head />');

        $string = $html->toString();

        $this->assertEquals($expectedString, $string);
    }

    public function testToStringWithValueAndNotConvertSpecialCharacters(): void
    {
        $expectedString = <<<HTML
        <html><head /></html>

        HTML;

        $html = new Element('html', '<head />', false);

        $string = $html->toString();

        $this->assertEquals($expectedString, $string);
    }

    public function testToStringWithAttributes(): void
    {
        $expectedString = <<<HTML
        <html lang="en" xmlns="http://www.w3.org/1999/xhtml" />

        HTML;

        $html = new Element('html');
        $html->addAttribute('lang', 'en');
        $html->addAttribute('xmlns', 'http://www.w3.org/1999/xhtml');

        $string = $html->toString();

        $this->assertEquals($expectedString, $string);
    }

    public function testToStringWithChildren(): void
    {
        $expectedString = <<<HTML
        <html>
            <head />
            <body />
        </html>

        HTML;

        $html = new Element('html');

        $head = new Element('head');
        $html->addChild($head);

        $body = new Element('body');
        $html->addChild($body);

        $string = $html->toString();

        $this->assertEquals($expectedString, $string);
    }

    public function testToStringWithValueAndChildren(): void
    {
        $expectedString = <<<HTML
        <html>
            <head />
            <body />
        </html>

        HTML;

        $html = new Element('html', 'nope');

        $head = new Element('head');
        $html->addChild($head);

        $body = new Element('body');
        $html->addChild($body);

        $string = $html->toString();

        $this->assertEquals($expectedString, $string);
    }

    public function testToStringFullExample(): void
    {
        $expectedString = <<<HTML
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

        $html = new Element('html');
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
        $this->expectExceptionMessage('The depth must be greater than or equal to 0.');

        $html = new Element('html');

        $html->toString(-1);
    }
}
