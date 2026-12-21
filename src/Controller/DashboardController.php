<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Response;

/**
 * /dashboard - sends every logged-in user to their own role's dashboard
 * (auto role detection). Use this URL for "Home" links.
 */
class DashboardController extends AppController
{
    /**
     * @return \Cake\Http\Response
     */
    public function index(): Response
    {
        return $this->redirect($this->currentUser()->dashboardUrl());
    }
}
