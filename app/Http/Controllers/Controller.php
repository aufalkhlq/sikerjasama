<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;

abstract class Controller extends BaseController
{
    // Shared controller base; extending Laravel base to enable middleware() helper.
    public function middleware($middleware, array $options = [])
    {
        return parent::middleware($middleware, $options);
    }
}
