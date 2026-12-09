<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use Illuminate\Http\RedirectResponse;

class AdController extends Controller
{
    public function click(Ad $ad): RedirectResponse
    {
        abort_unless($ad->is_active, 404);

        $ad->increment('clicks_count');

        $target = $ad->target_url ?: url('/');

        if (str_starts_with($target, '/') || str_starts_with($target, 'http://') || str_starts_with($target, 'https://')) {
            return redirect()->away($target);
        }

        return redirect()->route('home');
    }
}
