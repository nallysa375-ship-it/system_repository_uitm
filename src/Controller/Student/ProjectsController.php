<?php
declare(strict_types=1);

namespace App\Controller\Student;

use App\Controller\AppController;
use Cake\Http\Exception\ForbiddenException;

class ProjectsController extends AppController
{
    private const EDITABLE = ['draft', 'needs_changes'];
    private const TYPES = [
        'file' => ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'zip', 'mp4'],
        'screenshot' => ['jpg', 'jpeg', 'png'],
    ];
    private const MAX_BYTES = 30 * 1024 * 1024;

    private function student()
    {
        return $this->fetchTable('Students')->find()
            ->where(['user_id' => $this->currentUser()->id])->firstOrFail();
    }

    // Projek sendiri, atau projek yang student ini jadi ahli
    private function mine()
    {
        $id = $this->student()->id;
        $projects = $this->fetchTable('Projects');
        $member = $projects->ProjectMembers->find()->select(['project_id'])->where(['student_id' => $id]);

        return $projects->find()->where(['OR' => ['Projects.student_id' => $id, 'Projects.id IN' => $member]]);
    }

    private function load($id)
    {
        return $this->mine()->where(['Projects.id' => $id])
            ->contain(['ProjectMembers.Students', 'ProjectFiles', 'StatusHistory', 'ChangeRequests'])
            ->firstOrFail();
    }

    private function assertOwner($project): void
    {
        if ($project->student_id !== $this->student()->id) {
            throw new ForbiddenException('Only the project owner can do this.');
        }
    }

    public function index()
    {
        $projects = $this->mine()->orderBy(['Projects.modified' => 'DESC'])->all();
        $this->set(compact('projects'));
    }

    public function view($id)
    {
        $project = $this->load($id);
        $isOwner = $project->student_id === $this->student()->id;
        $editable = $isOwner && in_array($project->status, self::EDITABLE, true);
        $this->set(compact('project', 'isOwner', 'editable'));
    }

    public function add()
    {
        $student = $this->student();
        if (!$student->classroom_id) {
            $this->Flash->error('You are not assigned to a class yet. Please contact the admin.');

            return $this->redirect(['action' => 'index']);
        }
        $project = $this->fetchTable('Projects')->newEmptyEntity();
        $project->student_id = $student->id;
        $project->classroom_id = $student->classroom_id;
        $project->status = 'draft';

        return $this->form($project);
    }

    public function edit($id)
    {
        $project = $this->load($id);
        $this->assertOwner($project);
        if (!in_array($project->status, self::EDITABLE, true)) {
            $this->Flash->error('This project is locked and cannot be edited.');

            return $this->redirect(['action' => 'view', $id]);
        }

        return $this->form($project);
    }

    private function form($project)
    {
        $projects = $this->fetchTable('Projects');
        $classmates = $this->fetchTable('Students')->find('list', keyField: 'id', valueField: 'student_no')
            ->where(['classroom_id' => $project->classroom_id, 'id !=' => $project->student_id])
            ->toArray();

        if ($this->request->is(['post', 'put', 'patch'])) {
            $projects->patchEntity($project, $this->request->getData(), [
                'fields' => ['title', 'description', 'video_url', 'github_url', 'publish_consent'],
            ]);

            $uploads = [];
            $error = null;
            foreach (['file' => 'attachments', 'screenshot' => 'screenshots'] as $kind => $field) {
                foreach ((array)$this->request->getData($field) as $file) {
                    if (!is_object($file) || $file->getError() === UPLOAD_ERR_NO_FILE) {
                        continue;
                    }
                    $ext = strtolower(pathinfo((string)$file->getClientFilename(), PATHINFO_EXTENSION));
                    if ($file->getError() !== UPLOAD_ERR_OK || $file->getSize() > self::MAX_BYTES
                        || !in_array($ext, self::TYPES[$kind], true)) {
                        $error = 'File rejected: ' . $file->getClientFilename() . ' (check the file type and size; the limit is 30MB).';
                    }
                    $uploads[] = [$kind, $file, $ext];
                }
            }

            $submit = $this->request->getData('do') === 'submit';
            $hasVideo = $project->video_url
                || array_filter($uploads, fn($u) => $u[2] === 'mp4')
                || array_filter($project->project_files ?? [], fn($f) => str_ends_with($f->stored_name, '.mp4'));
            if ($submit && !$hasVideo) {
                $error = 'Add a video link or upload an MP4 file before submitting.';
            }

            if ($error) {
                $this->Flash->error($error);
            } else {
                if ($submit) {
                    $project->status = $project->status === 'needs_changes' ? 'resubmitted' : 'submitted';
                }
                if ($projects->save($project)) {
                    $this->saveExtras($project, $uploads, array_keys($classmates));
                    if ($submit || !$projects->StatusHistory->exists(['project_id' => $project->id])) {
                        $this->log_($project, $project->status);
                    }
                    $this->ActivityLog->record($submit ? 'update' : 'create', 'Saved project "' . $project->title . '"', 'Projects');
                    $this->Flash->success($submit ? 'Project submitted.' : 'Draft saved.');

                    return $this->redirect(['action' => 'view', $project->id]);
                }
                $this->Flash->error('Could not save. Please check the fields marked in red.');
            }
        }
        $selected = array_column($project->project_members ?? [], 'student_id');
        $this->set(compact('project', 'classmates', 'selected'));

        return $this->render('form');
    }

    private function saveExtras($project, array $uploads, array $allowed): void
    {
        $projects = $this->fetchTable('Projects');
        $projects->ProjectMembers->deleteAll(['project_id' => $project->id]);
        foreach (array_intersect((array)$this->request->getData('member_ids'), $allowed) as $studentId) {
            $projects->ProjectMembers->saveOrFail($projects->ProjectMembers->newEntity(
                ['project_id' => $project->id, 'student_id' => $studentId]
            ));
        }
        $dir = ROOT . DS . 'uploads' . DS;
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        foreach ($uploads as [$kind, $file, $ext]) {
            $stored = bin2hex(random_bytes(16)) . '.' . $ext;
            $file->moveTo($dir . $stored);
            $projects->ProjectFiles->saveOrFail($projects->ProjectFiles->newEntity([
                'project_id' => $project->id, 'kind' => $kind,
                'original_name' => $file->getClientFilename(), 'stored_name' => $stored,
            ]));
        }
    }

    private function log_($project, string $status, ?string $comment = null): void
    {
        $history = $this->fetchTable('StatusHistory');
        $history->saveOrFail($history->newEntity([
            'project_id' => $project->id, 'user_id' => $this->currentUser()->id,
            'status' => $status, 'comment' => $comment,
        ]));
    }

    public function download($projectId, $fileId)
    {
        $project = $this->load($projectId);
        $file = $this->fetchTable('ProjectFiles')->find()
            ->where(['id' => $fileId, 'project_id' => $project->id])->firstOrFail();

        return $this->response->withFile(
            ROOT . DS . 'uploads' . DS . $file->stored_name,
            ['download' => true, 'name' => $file->original_name]
        );
    }

    public function removeFile($projectId, $fileId)
    {
        $this->request->allowMethod('post');
        $project = $this->load($projectId);
        $this->assertOwner($project);
        if (!in_array($project->status, self::EDITABLE, true)) {
            throw new ForbiddenException('Project is locked.');
        }
        $files = $this->fetchTable('ProjectFiles');
        $file = $files->find()->where(['id' => $fileId, 'project_id' => $project->id])->firstOrFail();
        if ($files->delete($file)) {
            @unlink(ROOT . DS . 'uploads' . DS . $file->stored_name);
        }

        return $this->redirect(['action' => 'view', $project->id]);
    }

    public function requestChange($id)
    {
        $this->request->allowMethod('post');
        $project = $this->load($id);
        $this->assertOwner($project);
        $requests = $this->fetchTable('ChangeRequests');
        $reason = trim((string)$this->request->getData('reason'));

        if ($project->status !== 'approved' || $reason === ''
            || $requests->exists(['project_id' => $project->id, 'status' => 'pending'])) {
            $this->Flash->error('Enter a reason. Only approved projects can be changed, and only one request can be pending at a time.');
        } else {
            $requests->saveOrFail($requests->newEntity(
                ['project_id' => $project->id, 'reason' => $reason, 'status' => 'pending']
            ));
            $this->ActivityLog->record('create', 'Request change "' . $project->title . '"', 'Projects');
            $this->Flash->success('Request sent to your lecturer.');
        }

        return $this->redirect(['action' => 'view', $project->id]);
    }
}
