<?php

namespace App\View\Components;

use App\Models\Ad;
use Illuminate\View\Component;
use Illuminate\View\View;

class AdSlot extends Component
{
    public ?Ad $ad;

    public function __construct(
        public string $position,
        public string $wrapperClass = ''
    ) {
        $this->ad = Ad::query()
            ->active()
            ->forPosition($this->position)
            ->first();
    }

    public function render(): View|string
    {
        if (! $this->ad) {
            return '';
        }

        return view('components.ad-slot');
    }
}
