<?php

declare(strict_types=1);

namespace Bite\Nibble;

/**
 * @mixin View
 */
trait Analytics
{
    public function analytics(string $file): string
    {
        if ($this->isProduction) {
            return $this->readFile($file);
        }

        Helper::assertFileExists($this->rootDir . $file);

        return "<!--  (analytics)  -->\n";
    }
}