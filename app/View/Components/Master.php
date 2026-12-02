<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Country;
use App\Models\State;
use Illuminate\Support\Facades\DB;
use App\Models\Administrator;
use App\Models\Guild;

class master extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
       //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $country = Country::whereHas('members')
    ->whereHas('states', function($query) {
        $query->whereHas('lgas', function($subQuery) {
            $subQuery->whereHas('members');
        });
    })
    ->with(['states.lgas.members'])
    ->get();
        $admins = Administrator::all();
        $guilds = Guild::orderBy('name')->get();
        return view('components.master', compact('country', 'admins', 'guilds'));
    }
}
