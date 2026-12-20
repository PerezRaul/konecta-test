<?php

namespace App\Livewire;

use Illuminate\Contracts\View\View;
use Livewire\Component;

/**
 * Renders the authenticated user's dashboard.
 */
final class Dashboard extends Component
{
    /**
     * Render the dashboard inside the shared application layout.
     *
     * @return View The dashboard component view.
     */
    public function render(): View
    {
        return view('livewire.dashboard')
            ->layout('layouts.app', ['title' => 'Dashboard']);
    }
}
