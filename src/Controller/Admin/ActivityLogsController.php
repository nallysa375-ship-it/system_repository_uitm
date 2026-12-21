<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Model\Table\ActivityLogsTable;
use App\Service\PdfExporter;
use Cake\Http\Response;

/**
 * Admin > Activity Log : who did what, and when.
 * Read-only on purpose - an audit trail should not be editable.
 *
 * @property \App\Model\Table\ActivityLogsTable $ActivityLogs
 */
class ActivityLogsController extends AppController
{
    /**
     * @return void
     */
    public function index(): void
    {
        $filters = $this->filters();
        $query = $this->ActivityLogs->find('search', ...$filters);

        $logs = $this->paginate($query, [
            'limit' => 20,
            'order' => ['ActivityLogs.created' => 'DESC', 'ActivityLogs.id' => 'DESC'],
            'sortableFields' => ['ActivityLogs.created', 'ActivityLogs.user_name', 'ActivityLogs.action', 'ActivityLogs.module'],
        ]);
        $actions = ActivityLogsTable::ACTIONS;

        $this->set(compact('logs', 'filters', 'actions'));
    }

    /**
     * @param string|null $id Log id
     * @return void
     */
    public function view(?string $id = null): void
    {
        $log = $this->ActivityLogs->get($id, contain: ['Users']);
        $this->set(compact('log'));
    }

    /**
     * Export the (filtered) log to PDF. Max 1000 rows to keep the file small.
     *
     * @return \Cake\Http\Response
     */
    public function exportPdf(): Response
    {
        $filters = $this->filters();
        $logs = $this->ActivityLogs->find('search', ...$filters)
            ->orderBy(['ActivityLogs.created' => 'DESC', 'ActivityLogs.id' => 'DESC'])
            ->limit(1000)
            ->all();

        $this->ActivityLog->record('export', sprintf('Exported activity log to PDF (%d records)', $logs->count()));

        return (new PdfExporter())->download(
            $this,
            'Admin/ActivityLogs/pdf',
            ['logs' => $logs, 'filters' => $filters, 'actions' => ActivityLogsTable::ACTIONS],
            'activity-log-' . date('Ymd-His') . '.pdf',
            'landscape',
        );
    }

    /**
     * @return array{q: string, action: string, from: string, to: string, userId: string}
     */
    private function filters(): array
    {
        return [
            'q' => trim((string)$this->request->getQuery('q')),
            'action' => (string)$this->request->getQuery('action'),
            'from' => (string)$this->request->getQuery('from'),
            'to' => (string)$this->request->getQuery('to'),
            'userId' => (string)$this->request->getQuery('user_id'),
        ];
    }
}
