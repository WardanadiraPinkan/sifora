<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Helpers\AuthHelper;
use Models\Facility;

final class DosenFacilityController extends Controller
{
    public function action_index(): void
    {
        $user = \Helpers\AuthHelper::user();
        if ($user === null) {
            \Middleware\AuthMiddleware::handle();
        }

        $result = Facility::findAll([], 1, 100);
        $this->render('dosen.facilities.index', [
            'result' => $result,
        ]);
    }
}
