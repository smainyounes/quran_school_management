<?php

namespace App\View\Components;

use Illuminate\Support\HtmlString;
use Illuminate\View\Component;

/** <x-icon name="check" />: an SVG from resources/icons, drawn in the text colour. */
class Icon extends Component
{
    private static array $loaded = [];

    public function __construct(public string $name) {}

    public function render(): HtmlString
    {
        return new HtmlString(self::$loaded[$this->name] ??= file_get_contents(resource_path("icons/$this->name.svg")));
    }
}
