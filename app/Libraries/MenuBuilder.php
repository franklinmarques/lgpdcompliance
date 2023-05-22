<?php

namespace App\Libraries;

class MenuBuilder
{
    private array $menu;
    private bool $activeUrl = false;
    private string $activeTitle = '404';
    public readonly string $activeIcon;
    private string $data;

    public function __construct()
    {
        if (session('tipo') == 'administrador') {
            $this->menu = include APPPATH . 'Menus/Administrator.php';
        } else {
            $this->menu = include APPPATH . 'Menus/Company.php';
        }
        $data = '';
        foreach ($this->menu as $item) {
            $data .= $this->setItem($item);
            if ($this->activeUrl and array_key_exists('icon', $item)) {
                //$this->activeTitle = $item['title'];
                $this->activeIcon = "fa fa-{$item['icon']}";
            }
            $this->activeUrl = false;
        }
        $this->data = $data;
    }

    public function __toString(): string
    {
        return $this->data;
    }

    public function getTitle()
    {
        return $this->activeTitle;
    }

    private function setItem($item, $subLevel = false): string
    {
        if (array_key_exists('children', $item)) {
            return $this->setSubMenu($item, $subLevel);
        }
        $title = array_key_exists('title', $item) ? $item['title'] : '';
        $icon = array_key_exists('icon', $item) ? '<i class="fa fa-' . $item['icon'] . '"></i> ' : '';
        $url = array_key_exists('url', $item) ? base_url($item['url']) : '#';
        $isActive = '';
        if ($url == current_url()) {
            $isActive = ' class="active"';
            $this->activeUrl = true;
            if (empty($this->activeTitle)) {
                $this->activeTitle = $item['title'];
            }
        }
        return '<li' . $isActive . '>
                    <a href="' . $url . '">
                        ' . $icon . '<span>' . $title . '</span>
                    </a>
                </li>';
    }

    private function setSubMenu($item, $subLevel = false): string
    {
        $title = array_key_exists('title', $item) ? $item['title'] : '';
        $icon = array_key_exists('icon', $item) ? '<i class="fa fa-' . $item['icon'] . '"></i> ' : '';
        $subItems = '';
        if (is_array($item['children'])) {
            foreach ($item['children'] as $item) {
                $subItems .= $this->setItem($item, array_key_exists('children', $item));
            }
        }
        $isActive = $this->activeUrl ? ' active' : '';
        if ($subLevel) {
            return '<li class="dcjq-parent-li' . $isActive . '">
                        <a href="javascript:void(0);" class="dcjq-parent' . $isActive . '">
                            <span>' . $title . '</span>
                            <span class="dcjq-icon"></span>
                        </a>
                        <ul class="menu">
                            ' . $subItems . '
                        </ul>
                    </li>';
        }
        return '<li class="dcjq-parent-li sub-menu' . $isActive . '">
                    <a href="javascript:void(0);" class="dcjq-parent' . $isActive . '">
                        ' . $icon . '
                        <span>' . $title . '</span>
                        <span class="dcjq-icon"></span>
                    </a>
                    <ul class="sub">
                        ' . $subItems . '
                    </ul>
                </li>';
    }
}
