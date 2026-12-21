<?php
declare(strict_types=1);

namespace App\Controller\Organisation;

/**
 * Organisation dashboard: company profile summary.
 */
class DashboardController extends AppController
{
    /**
     * @return void
     */
    public function index(): void
    {
        $organisation = $this->fetchTable('Organisations')->find()
            ->where(['user_id' => $this->currentUser()->id])
            ->first();
        $this->set(compact('organisation'));
    }
}
