<?php

namespace Html\Models;

use Html\Exceptions\HtmlException;

interface ElementInterface
{
    /**
     * @throws HtmlException
     */
    public function addAttribute(string $name, string $value): static;

    public function addChild(ElementInterface $element): static;

    /**
     * @throws HtmlException
     */
    public function toString(int $depth = 0): string;
}
