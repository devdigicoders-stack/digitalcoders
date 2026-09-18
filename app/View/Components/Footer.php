<?php

namespace App\View\Components;

use App\Http\Controllers\BlogController;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Footer extends Component
{
    /**
     * The 3 latest blogs for the footer.
     */
    public array $latestBlogs = [];

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->latestBlogs = BlogController::getLatestBlogs(3);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View
    {
        return view('components.footer');
    }
}
