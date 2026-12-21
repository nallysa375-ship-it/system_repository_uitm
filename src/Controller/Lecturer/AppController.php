<?php
declare(strict_types=1);

namespace App\Controller\Lecturer;

use App\Controller\AppController as BaseController;
use App\Model\Entity\User;

/**
 * Base controller for everything under /lecturer/...
 * Only users with role "lecturer" can open these pages.
 *
 * Teammates: put your lecturer pages in src/Controller/Lecturer/ and extend this class.
 */
class AppController extends BaseController
{
    /**
     * @var list<string>
     */
    protected array $allowedRoles = [User::ROLE_LECTURER];
}
