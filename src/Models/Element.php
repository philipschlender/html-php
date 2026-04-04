<?php

namespace Html\Models;

use Html\Exceptions\HtmlException;

class Element implements ElementInterface
{
    protected string $name;

    /**
     * @var array<string,string>
     */
    protected array $attributes;

    /**
     * @var array<int,ElementInterface>
     */
    protected array $children;

    /**
     * @throws HtmlException
     */
    public function __construct(
        string $name,
        protected ?string $value = null,
        protected bool $convertSpecialCharacters = true,
    ) {
        if (1 !== preg_match('/^[0-9a-zA-Z\-]+$/', $name)) {
            throw new HtmlException('The name must only contain numbers, letters and dashes.');
        }

        $this->name = $name;
        $this->attributes = [];
        $this->children = [];
    }

    /**
     * @throws HtmlException
     */
    public function addAttribute(string $name, string $value): static
    {
        if (1 !== preg_match('/^[0-9a-zA-Z\-]+$/', $name)) {
            throw new HtmlException('The name must only contain numbers, letters and dashes.');
        }

        $this->attributes[$name] = $value;

        return $this;
    }

    public function addChild(ElementInterface $element): static
    {
        $this->children[] = $element;

        return $this;
    }

    /**
     * @throws HtmlException
     */
    public function toString(int $depth = 0): string
    {
        if ($depth < 0) {
            throw new HtmlException('The depth must be greater than or equal to 0.');
        }

        $html = sprintf('%s<%s', $this->getSpaces($depth), $this->name);

        if (!empty($this->attributes)) {
            foreach ($this->attributes as $name => $value) {
                $html = sprintf('%s %s="%s"', $html, $name, $this->convertSpecialCharacters($value));
            }
        }

        if (!empty($this->children)) {
            $html = sprintf("%s>\n", $html);

            foreach ($this->children as $child) {
                $html = sprintf('%s%s', $html, $child->toString($depth + 1));
            }

            $html = sprintf("%s%s</%s>\n", $html, $this->getSpaces($depth), $this->name);
        } elseif (is_string($this->value)) {
            $value = $this->value;

            if ($this->convertSpecialCharacters) {
                $value = $this->convertSpecialCharacters($this->value);
            }

            $html = sprintf("%s>%s</%s>\n", $html, $value, $this->name);
        } else {
            $html = sprintf("%s />\n", $html);
        }

        return $html;
    }

    protected function convertSpecialCharacters(string $string): string
    {
        return htmlspecialchars($string, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
    }

    /**
     * @throws HtmlException
     */
    protected function getSpaces(int $depth): string
    {
        if ($depth < 0) {
            throw new HtmlException('The depth must be greater than or equal to 0.');
        }

        return str_repeat(' ', $depth * 4);
    }
}
