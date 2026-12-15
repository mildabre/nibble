<?php

declare(strict_types=1);

namespace Bite\Nibble;

/**
 * @mixin View
 */
trait Description
{
    private string $description = '';

    public function descriptionTag(): string
    {
        return $this->description ? "<meta name=\"description\" content=\"" . Helper::escape($this->description) . "\">\n" : '';
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }
}