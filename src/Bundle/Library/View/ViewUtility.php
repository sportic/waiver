<?php

namespace Sportic\Waiver\Bundle\Library\View;

use Sportic\Waiver\Utility\WaiverPaths;

class ViewUtility
{
    public const NAMESPACE = 'SporticWaiver';
    public static function registerViewPaths($view, $module = null): void
    {
        $path = realpath(WaiverPaths::resources('/views/' . $module));
        $view->addPath($path);
        $view->addPath($path, self::NAMESPACE);
    }
}
