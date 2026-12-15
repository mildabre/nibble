<?php

declare(strict_types=1);

namespace Bite\Nibble;

/**
 * @mixin View
 */
trait SideNavMenu
{
    private array $menuData;

    public function setSideNavMenu(array $menuData): static
    {
        $this->menuData = $menuData;

        return $this;
    }

    public function sideMenuItems(): string
    {
        $html = "";

        foreach ($this->menuData as $key => $caption) {

            if ($caption === "MENU_SPACER") {
                $html .= "\n\n<li class='menu-spacer'>&nbsp;</li>\n";

            } else {
                $slug = $key === self::HomeKey ? '' : $key;
                $selected = $this->request->slug === $slug ? " class='selected'" : '';
                $href = $this->request->basePath . '/' . $slug;
                $html .= "\n<li$selected><a href='$href'>$caption</a></li>";
            }
        }

        $html .= "\n\n";

        return $html;
    }
}