<?php

namespace App\View\Components\ui;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class btn extends Component
{
    public $content;
    public $url;
    public $bgcolor;
    public $textcolor;

    /**
     * Create a new component instance.
     */
    public function __construct($url = "#", $content = "Button", $bgcolor = "bg-orange-400", $textcolor = "text-white")
    {
        $this->content = $content;
        $this->url = $url;
        $this->bgcolor = $bgcolor;
        $this->textcolor = $textcolor;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.ui.btn');
    }
}