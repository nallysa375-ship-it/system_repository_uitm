<?php
declare(strict_types=1);

namespace App\Controller\Student;

use App\Controller\AppController as BaseController;
use App\Model\Entity\User;

/**
 * Base controller for everything under /student/...
 * Only users with role "student" can open these pages.
 *
 * Teammates: put your student pages in src/Controller/Student/ and extend this class.
 */
class AppController extends BaseController
{
    /**
     * @var list<string>
     */
    protected array $allowedRoles = [User::ROLE_STUDENT];
}
