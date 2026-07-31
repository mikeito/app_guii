<?php

namespace App\View;

use Illuminate\View\View;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\App;

class LocaleComposer
{
    public function compose(View $view)
    {
        if (Session::get('locale') === 'fr') {
            App::setLocale('fr');
        }
    }
}
