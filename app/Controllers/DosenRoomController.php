<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Helpers\AuthHelper;
use Models\Room;

final class DosenRoomController extends Controller
{
    public function action_index(): void
    {
        $user = \Helpers\AuthHelper::user();
        if ($user === null) {
            \Middleware\AuthMiddleware::handle();
        }

        $result = Room::findAll([], 1, 100);
        $this->render('dosen.rooms.index', [
            'result' => $result,
            'user_id' => (int) $user['id'],
        ]);
    }
}
