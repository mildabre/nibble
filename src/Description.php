<?php

declare(strict_types=1);

namespace Bite\Nibble;

/**
 * @mixin View
 */
trait Description
{
    private ?string $descriptionCache = null;

    public string $description {
        set {
            $this->descriptionCache = $value;
        }
    }

    public function descriptionTag(): string
    {
        return $this->descriptionCache !== null ? "<meta name=\"description\" content=\"" . Helper::escape($this->descriptionCache) . "\">\n" : '';
    }
}