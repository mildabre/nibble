<?php

declare(strict_types=1);

namespace Bite\Nibble;

use LogicException;
use RuntimeException;

/**
 * template context, layout file, data, page template blocks
 * optional features (title, description, lang, ...) are mixed into final FrontView/AdminView via traits
 */
abstract class View
{
    public const string HomeKey = '@home';

    public function __construct(
        public readonly Request $request,
        public readonly string $rootDir,
        protected readonly bool $isProduction,
    ) {}

    /* layout */

    /**
     * @internal
     */
    private(set) string|false|null $layoutFile = null;      // reads Controller

    public function setLayoutFile(string|false $file): static
    {
        if (is_string($file)) {
            if (!str_starts_with($file, $this->rootDir . '/')) {
                throw new LogicException("Layout file '$file' must be absolute path inside rootDir, use \$view->rootDir . '/...'.");
            }
            if (!is_file($file)) {
                throw new RuntimeException("Layout file '$file' not found.");
            }
        }

        $this->layoutFile = $file;

        return $this;
    }

    /* blocks */

    protected string $blockHead = '';

    protected string $blockContent = '';

    public function blockHead(): string
    {
        return $this->blockHead;
    }

    public function blockContent(): string
    {
        return $this->blockContent;
    }

    /**
     * @internal uses only Controller
     */
    public function attachBlocks(string $content, string $head): void
    {
        $this->blockContent = $content;
        $this->blockHead = $head;
    }

    /* get file */

    public function readFile(string $file): string
    {
        $filepath = $this->rootDir . $file;

        Helper::assertFileExists($filepath);

        if (str_ends_with($file, '.css')) {
            return "<style>\n" . file_get_contents($filepath) . "\n</style>\n";
        }

        if (str_ends_with($file, '.js')) {
            return "<script>\n" . file_get_contents($filepath) . "\n</script>\n";
        }

        return file_get_contents($filepath);
    }

    /* title */

    abstract protected function defaultTitle(): string;

    private ?string $titleCache;

    public string $title {
        set {
            $this->titleCache = $value;
        }
    }

    public function title(): string
    {
        return Helper::escape($this->titleCache ?? $this->defaultTitle());
    }
}