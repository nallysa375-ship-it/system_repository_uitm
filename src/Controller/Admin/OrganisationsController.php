<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Model\Entity\User;
use Cake\Http\Response;
use Cake\I18n\DateTime;

/**
 * Admin > Organisations : review company registrations.
 * New registrations are "pending" - approve to let them log in,
 * reject to keep them out.
 *
 * @property \App\Model\Table\OrganisationsTable $Organisations
 */
class OrganisationsController extends AppController
{
    /**
     * @return void
     */
    public function index(): void
    {
        $q = trim((string)$this->request->getQuery('q'));
        $status = (string)$this->request->getQuery('status');

        $query = $this->Organisations->find()->contain(['Users']);
        if ($q !== '') {
            $like = '%' . $q . '%';
            $query->where(['OR' => [
                'Organisations.company_name LIKE' => $like,
                'Organisations.registration_no LIKE' => $like,
                'Organisations.industry LIKE' => $like,
                'Users.name LIKE' => $like,
                'Users.email LIKE' => $like,
            ]]);
        }
        if (array_key_exists($status, User::statuses())) {
            $query->where(['Users.status' => $status]);
        }

        $organisations = $this->paginate($query, [
            'limit' => 10,
            'order' => ['Organisations.created' => 'DESC'],
            'sortableFields' => ['Organisations.company_name', 'Organisations.industry', 'Users.status', 'Organisations.created'],
        ]);
        $pendingCount = $this->Organisations->find()->contain(['Users'])->where(['Users.status' => User::STATUS_PENDING])->count();

        $this->set(compact('organisations', 'q', 'status', 'pendingCount'));
    }

    /**
     * @param string|null $id Organisation id
     * @return void
     */
    public function view(?string $id = null): void
    {
        $organisation = $this->Organisations->get($id, contain: ['Users']);
        $this->set(compact('organisation'));
    }

    /**
     * Approve a registration -> the company can log in.
     *
     * @param string|null $id Organisation id
     * @return \Cake\Http\Response
     */
    public function approve(?string $id = null): Response
    {
        return $this->changeStatus($id, User::STATUS_ACTIVE);
    }

    /**
     * Reject a registration -> the company cannot log in.
     *
     * @param string|null $id Organisation id
     * @return \Cake\Http\Response
     */
    public function reject(?string $id = null): Response
    {
        return $this->changeStatus($id, User::STATUS_INACTIVE);
    }

    /**
     * Delete the organisation and its login account.
     *
     * @param string|null $id Organisation id
     * @return \Cake\Http\Response
     */
    public function delete(?string $id = null): Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $organisation = $this->Organisations->get($id, contain: ['Users']);
        $users = $this->fetchTable('Users');

        $deleted = $users->getConnection()->transactional(function () use ($organisation, $users) {
            $this->fetchTable('ActivityLogs')->updateAll(['user_id' => null], ['user_id' => $organisation->user_id]);

            return $users->delete($organisation->user);
        });
        if ($deleted) {
            $this->ActivityLog->record('delete', sprintf('Deleted organisation: %s', $organisation->company_name));
            $this->Flash->success(__('{0} has been deleted.', $organisation->company_name));
        } else {
            $this->Flash->error(__('The organisation could not be deleted.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * @param string|null $id Organisation id
     * @param string $status New user status
     * @return \Cake\Http\Response
     */
    private function changeStatus(?string $id, string $status): Response
    {
        $this->request->allowMethod(['post']);
        $organisation = $this->Organisations->get($id, contain: ['Users']);

        $organisation->user->status = $status;
        $organisation->setDirty('user', true);
        if ($status === User::STATUS_ACTIVE) {
            $organisation->approved_at = DateTime::now();
        }

        if ($this->Organisations->save($organisation, ['associated' => ['Users']])) {
            $approved = $status === User::STATUS_ACTIVE;
            $this->ActivityLog->record(
                $approved ? 'approve' : 'reject',
                sprintf('%s organisation: %s', $approved ? 'Approved' : 'Rejected', $organisation->company_name),
            );
            $this->Flash->success($approved
                ? __('{0} has been approved and can now log in.', $organisation->company_name)
                : __('{0} has been rejected.', $organisation->company_name));
        } else {
            $this->Flash->error(__('Status could not be changed.'));
        }

        return $this->redirect($this->referer(['action' => 'index'], true));
    }
}
