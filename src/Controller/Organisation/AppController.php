<?php
declare(strict_types=1);

namespace App\Controller\Organisation;

use App\Controller\AppController as BaseController;
use App\Model\Entity\User;

/**
 * Base controller for everything under /organisation/...
 * Only users with role "organisation" can open these pages.
 *
 * Teammates: put your organisation pages in src/Controller/Organisation/ and extend this class.
 */
class AppController extends BaseController
{
    /**
     * @var list<string>
     */
    protected array $allowedRoles = [User::ROLE_ORGANISATION];
}
