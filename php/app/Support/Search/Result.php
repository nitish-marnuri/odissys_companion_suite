<?php

namespace App\Support\Search;

class Result
{
    public string $text;

    public string $icon;

    public string $href;

    public string $type;

    public function __construct(string $text, string $type, string $icon, string $href)
    {
        $this->text = $text;
        $this->icon = $icon;
        $this->href = $href;
        $this->type = $type;
    }
}
