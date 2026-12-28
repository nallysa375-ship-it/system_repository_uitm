<?php
declare(strict_types=1);

namespace App\Controller\Student;

use App\Controller\AppController;
use Cake\Http\Exception\ForbiddenException;
use Cake\I18n\DateTime;

/**
 * Student projects. A project is a row in `videos`, the same table the
 * lecturer and organisation pages use.
 *   video_path     = https link (YouTube is embedded) OR 'videos/p_xxx.mp4' inside webroot
 *   thumbnail_path = 'img/projects/p_xxx.jpg' inside webroot (first screenshot)
 */
class ProjectsController extends AppController
{
    private const FILE_TYPES = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'zip', 'mp4'];
    private const IMAGE_TYPES = ['jpg', 'jpeg', 'png'];
    private const MAX_BYTES = 30 * 1024 * 1024;

    private function student()
    {
        return $this->fetchTable('Students')->find()
            ->where(['user_id' => $this->currentUser()->id])->firstOrFail();
    }

    private function mine()
    {
        $id = $this->student()->id;
        $member = $this->fetchTable('ProjectMembers')->find()->select(['video_id'])->where(['student_id' => $id]);

        return $this->fetchTable('Videos')->find()
            ->where(['OR' => ['Videos.student_id' => $id, 'Videos.id IN' => $member]]);
    }

    private function load($id)
    {
        return $this->mine()->where(['Videos.id' => $id])->firstOrFail();
    }

    private function isOwner($video): bool
    {
        return $video->student_id === $this->student()->id;
    }

    // Students may edit only after the lecturer asked for corrections
    private function isEditable($video): bool
    {
        return $this->isOwner($video) && $video->status === 'correction_requested' && $video->locked_at === null;
    }

    private function logStatus($video, string $status): void
    {
        $history = $this->fetchTable('StatusHistory');
        $history->saveOrFail($history->newEntity([
            'video_id' => $video->id, 'user_id' => $this->currentUser()->id, 'status' => $status,
        ]));
    }

    public function index()
    {
        $videos = $this->mine()->orderBy(['Videos.modified' => 'DESC'])->all();
        $this->set(compact('videos'));
    }

    public function view($id)
    {
        $video = $this->load($id);
        $members = $this->fetchTable('ProjectMembers')->find()->contain(['Students'])->where(['video_id' => $video->id])->all();
        $files = $this->fetchTable('ProjectFiles')->find()->where(['video_id' => $video->id])->all();
        $history = $this->fetchTable('StatusHistory')->find()->where(['video_id' => $video->id])->orderBy(['id' => 'ASC'])->all();
        $feedback = $this->fetchTable('Evaluations')->find()->where(['video_id' => $video->id])->orderBy(['created' => 'ASC'])->all();
        $requests = $this->fetchTable('ChangeRequests')->find()->where(['video_id' => $video->id])->orderBy(['id' => 'DESC'])->all();
        $isOwner = $this->isOwner($video);
        $editable = $this->isEditable($video);
        $this->set(compact('video', 'members', 'files', 'history', 'feedback', 'requests', 'isOwner', 'editable'));
    }

    public function add()
    {
        $student = $this->student();
        if (!$student->classroom_id) {
            $this->Flash->error('You are not assigned to a class yet. Please contact the admin.');

            return $this->redirect(['action' => 'index']);
        }
        // Each student (or group) submits once. Changes only after the lecturer allows resubmission.
        if ($this->mine()->count() > 0) {
            $this->Flash->error('You have already submitted a project. Open it from the list to see its status.');

            return $this->redirect(['action' => 'index']);
        }
        $video = $this->fetchTable('Videos')->newEmptyEntity();
        $video->student_id = $student->id;
        $video->classroom_id = $student->classroom_id;

        return $this->form($video);
    }

    public function edit($id)
    {
        $video = $this->load($id);
        if (!$this->isEditable($video)) {
            $this->Flash->error('This project is locked. You can edit it only when your lecturer asks for corrections.');

            return $this->redirect(['action' => 'view', $id]);
        }

        return $this->form($video);
    }

    private function form($video)
    {
        $isNew = $video->isNew();
        $videos = $this->fetchTable('Videos');
        $members = $this->fetchTable('ProjectMembers');
        $classmates = $this->fetchTable('Students')->find('list', keyField: 'id', valueField: 'student_no')
            ->where(['classroom_id' => $video->classroom_id, 'id !=' => $video->student_id])->toArray();
        $selected = $isNew ? [] : $members->find()->where(['video_id' => $video->id])->all()->extract('student_id')->toList();
        $videoUrl = str_starts_with((string)$video->video_path, 'http') ? (string)$video->video_path : '';

        if ($this->request->is(['post', 'put', 'patch'])) {
            $data = $this->request->getData();
            $videoUrl = trim((string)($data['video_url'] ?? ''));
            $title = trim((string)($data['title'] ?? ''));
            $github = trim((string)($data['github_url'] ?? ''));
            $video->set([
                'title' => $title,
                'description' => trim((string)($data['description'] ?? '')),
                'category' => trim((string)($data['category'] ?? '')) ?: null,
                'tech_stack' => trim((string)($data['tech_stack'] ?? '')) ?: null,
                'github_url' => $github ?: null,
                'publish_consent' => empty($data['publish_consent']) ? 0 : 1,
            ]);
            if ($title === '' || mb_strlen($title) > 200) {
                $video->setError('title', 'Enter a title (up to 200 characters).');
            }
            if ($github !== '' && !preg_match('#^https://github\.com/\S+$#', $github)) {
                $video->setError('github_url', 'Use a GitHub link: https://github.com/...');
            }
            if ($videoUrl !== '' && !preg_match('#^https://\S+$#', $videoUrl)) {
                $video->setError('video_url', 'The link must start with https://');
            }

            // Check uploads, then decide where each one goes
            $plan = [];
            $records = [];
            $mp4Set = false;
            $thumbSet = false;
            foreach (['file' => 'attachments', 'image' => 'screenshots'] as $kind => $field) {
                foreach ((array)($data[$field] ?? []) as $file) {
                    if (!is_object($file) || $file->getError() === UPLOAD_ERR_NO_FILE) {
                        continue;
                    }
                    $ext = strtolower(pathinfo((string)$file->getClientFilename(), PATHINFO_EXTENSION));
                    $allowed = $kind === 'file' ? self::FILE_TYPES : self::IMAGE_TYPES;
                    if ($file->getError() !== UPLOAD_ERR_OK || $file->getSize() > self::MAX_BYTES || !in_array($ext, $allowed, true)) {
                        $video->setError('title', 'File rejected: ' . $file->getClientFilename() . ' (check the file type and size; the limit is 30MB).');
                        continue;
                    }
                    $name = 'p_' . bin2hex(random_bytes(12)) . '.' . $ext;
                    if ($ext === 'mp4' && !$mp4Set) {
                        $video->video_path = 'videos/' . $name;
                        $plan[] = [$file, WWW_ROOT . 'videos' . DS, $name];
                        $mp4Set = true;
                    } elseif ($kind === 'image' && !$thumbSet) {
                        $video->thumbnail_path = 'img/projects/' . $name;
                        $plan[] = [$file, WWW_ROOT . 'img' . DS . 'projects' . DS, $name];
                        $thumbSet = true;
                    } else {
                        $plan[] = [$file, ROOT . DS . 'uploads' . DS, $name];
                        $records[] = [
                            'kind' => $kind === 'image' ? 'screenshot' : 'file',
                            'original_name' => $file->getClientFilename(), 'stored_name' => $name,
                        ];
                    }
                }
            }
            if (!$mp4Set && $videoUrl !== '') {
                $video->video_path = $videoUrl;
            }
            if (!$video->video_path) {
                $video->setError('video_url', 'Add a video link or upload an MP4 file.');
            }

            if (!$video->hasErrors()) {
                $video->status = 'submitted';
                $video->submitted_at = DateTime::now();
                if ($isNew) {
                    $video->is_published = 0;
                }
                if ($videos->save($video)) {
                    foreach ($plan as [$file, $dir, $name]) {
                        if (!is_dir($dir)) {
                            mkdir($dir, 0755, true);
                        }
                        $file->moveTo($dir . $name);
                    }
                    $members->deleteAll(['video_id' => $video->id]);
                    foreach (array_intersect((array)($data['member_ids'] ?? []), array_keys($classmates)) as $sid) {
                        $members->saveOrFail($members->newEntity(['video_id' => $video->id, 'student_id' => $sid]));
                    }
                    $files = $this->fetchTable('ProjectFiles');
                    foreach ($records as $r) {
                        $files->saveOrFail($files->newEntity($r + ['video_id' => $video->id]));
                    }
                    if (!$isNew) {
                        $this->fetchTable('ChangeRequests')->updateAll(
                            ['status' => 'approved'],
                            ['video_id' => $video->id, 'status' => 'pending']
                        );
                    }
                    $this->logStatus($video, $isNew ? 'submitted' : 'resubmitted');
                    $this->ActivityLog->record($isNew ? 'create' : 'update', 'Submitted project "' . $video->title . '"', 'Projects');
                    $this->Flash->success($isNew ? 'Project submitted.' : 'Project resubmitted.');

                    return $this->redirect(['action' => 'view', $video->id]);
                }
            }
            $this->Flash->error('Could not save. Please check the fields marked in red.');
            $selected = (array)($data['member_ids'] ?? []);
        }
        $this->set(compact('video', 'classmates', 'selected', 'videoUrl', 'isNew'));

        return $this->render('form');
    }

    public function download($id, $fileId)
    {
        $video = $this->load($id);
        $file = $this->fetchTable('ProjectFiles')->find()->where(['id' => $fileId, 'video_id' => $video->id])->firstOrFail();

        return $this->response->withFile(
            ROOT . DS . 'uploads' . DS . $file->stored_name,
            ['download' => true, 'name' => $file->original_name]
        );
    }

    public function removeFile($id, $fileId)
    {
        $this->request->allowMethod('post');
        $video = $this->load($id);
        if (!$this->isEditable($video)) {
            throw new ForbiddenException('Project is locked.');
        }
        $files = $this->fetchTable('ProjectFiles');
        $file = $files->find()->where(['id' => $fileId, 'video_id' => $video->id])->firstOrFail();
        if ($files->delete($file)) {
            @unlink(ROOT . DS . 'uploads' . DS . $file->stored_name);
        }

        return $this->redirect(['action' => 'view', $video->id]);
    }

    public function requestChange($id)
    {
        $this->request->allowMethod('post');
        $video = $this->load($id);
        if (!$this->isOwner($video)) {
            throw new ForbiddenException('Only the project owner can do this.');
        }
        $requests = $this->fetchTable('ChangeRequests');
        $reason = trim((string)$this->request->getData('reason'));

        if ($video->status !== 'approved' || $reason === ''
            || $requests->exists(['video_id' => $video->id, 'status' => 'pending'])) {
            $this->Flash->error('Enter a reason. Only approved projects can be changed, and only one request can be pending at a time.');
        } else {
            $requests->saveOrFail($requests->newEntity(['video_id' => $video->id, 'reason' => $reason, 'status' => 'pending']));
            // The lecturer sees this under "Evaluation History & Comments" and decides
            // whether to press "Allow Resubmission". The project is NOT unlocked here.
            $evaluations = $this->fetchTable('Evaluations');
            $evaluations->saveOrFail($evaluations->newEntity([
                'video_id' => $video->id,
                'evaluator_id' => $this->currentUser()->id,
                'decision' => 'comment',
                'comment' => '[Change request from student] ' . $reason,
            ]));
            $this->ActivityLog->record('create', 'Change request for "' . $video->title . '"', 'Projects');
            $this->Flash->success('Request sent to your lecturer.');
        }

        return $this->redirect(['action' => 'view', $video->id]);
    }
}
