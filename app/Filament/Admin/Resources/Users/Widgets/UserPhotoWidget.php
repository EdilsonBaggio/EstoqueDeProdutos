<?php

namespace App\Filament\Admin\Resources\Users\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class UserPhotoWidget extends Widget
{
    protected string $view = 'filament.admin.resources.users.widgets.user-photo-widget';


    protected function getViewData(): array
    {
        return [
            'user' => Auth::user(),
        ];
    }
}
