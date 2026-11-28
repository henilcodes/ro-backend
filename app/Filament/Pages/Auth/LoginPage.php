<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login as PagesLogin;

class LoginPage extends PagesLogin
{
    public function mount(): void
    {
        parent::mount();

        $this->form->fill([
            'remember'=>true,
        ]);
    }
}
