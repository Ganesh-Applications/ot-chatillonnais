<?php

namespace App\View\Components;

use App\Fields\CategoryField;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Sticker extends Component
{
    public $label;
    public $icon;
    public array $classes;

    public function __construct($label, $categoryId)
    {
        $this->label = $label;
        $this->icon = get_field('icon', 'term_' . $categoryId);

        // Couleur de la catégorie, ou de son parent
        $this->classes = CategoryField::chipClasses(CategoryField::colorOf((int) $categoryId));
    }

    public function render(): View|Closure|string
    {
        return view('components.sticker');
    }
}
