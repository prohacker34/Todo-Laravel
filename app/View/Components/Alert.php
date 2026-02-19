<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Alert extends Component
{
    public $type;

    // Constructor to accept data
    public function __construct($type = 'info')
    {
        $this->type = $type;
    }

    // Render the view
    public function render()
    {
        return view('components.alert');
    }
}
