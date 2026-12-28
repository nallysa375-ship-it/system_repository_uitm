<?php
declare(strict_types=1);

namespace App\Controller\Lecturer;

use App\Controller\AppController;
use App\Service\PdfExporter;
use Cake\Http\Exception\ForbiddenException;

class EvaluationsController extends AppController
{
    public function index()
    {
        $user = $this->currentUser();
        $lecturer = $this->fetchTable('Lecturers')
            ->find()
            ->where(['user_id' => $user->id])
            ->firstOrFail();

        $classId = $this->request->getQuery('classroom_id');
        $status  = $this->request->getQuery('status');

        $Videos = $this->fetchTable('Videos');

        $query = $Videos->find()
            ->contain(['Classrooms', 'Students'])
            ->where(['Classrooms.lecturer_id' => $lecturer->id])
            ->orderBy(['Videos.submitted_at' => 'DESC']);

        if ($classId) {
            $query->where(['Videos.classroom_id' => $classId]);
        }
        if ($status && in_array($status, ['submitted','under_review','correction_requested','approved'], true)) {
            $query->where(['Videos.status' => $status]);
        }

        $videos = $this->paginate($query, ['limit' => 15]);

        $classes = $this->fetchTable('Classrooms')->find()
            ->where(['lecturer_id' => $lecturer->id])
            ->all();

        $this->set(compact('videos', 'classes', 'classId', 'status'));
    }

    public function view($id = null)
    {
        $video = $this->getOwnedVideoOrFail($id);

        $video = $this->fetchTable('Videos')->find()
            ->contain([
                'Classrooms',
                'Students',
                'Evaluations' => [
                    'sort' => ['Evaluations.created' => 'ASC'],
                    'Evaluators',
                ],
            ])
            ->where(['Videos.id' => $video->id])
            ->firstOrFail();

        $isLocked = ($video->status === 'approved' || $video->locked_at !== null);
        $this->set(compact('video', 'isLocked'));
    }

    public function addComment($videoId)
    {
        $this->request->allowMethod(['post']);
        $video = $this->getOwnedVideoOrFail($videoId);

        if ($video->status === 'approved' || $video->locked_at !== null) {
            $this->Flash->error('This project has been approved and locked. Comments can no longer be added.');
            return $this->redirect(['action' => 'view', $video->id]);
        }

        $comment = trim((string)$this->request->getData('comment'));
        if ($comment === '') {
            $this->Flash->error('Comment cannot be empty.');
            return $this->redirect(['action' => 'view', $video->id]);
        }

        $Evaluations = $this->fetchTable('Evaluations');
        $entity = $Evaluations->newEntity([
            'video_id' => $video->id,
            'evaluator_id' => $this->currentUser()->id,
            'decision' => 'comment',
            'comment' => $comment,
        ]);

        if ($Evaluations->save($entity)) {
            if ($video->status === 'submitted') {
                $video->status = 'under_review';
                $this->fetchTable('Videos')->save($video);
            }
            $this->ActivityLog->record('create', 'Commented on video "' . $video->title . '"', 'Evaluations');
            $this->Flash->success('Comment saved.');
        } else {
            $this->Flash->error('Failed to save comment.');
        }

        return $this->redirect(['action' => 'view', $video->id]);
    }

    public function requestCorrection($videoId)
    {
        $this->request->allowMethod(['post']);
        $video = $this->getOwnedVideoOrFail($videoId);

        if ($video->status === 'approved' || $video->locked_at !== null) {
            $this->Flash->error('This project is already locked.');
            return $this->redirect(['action' => 'view', $video->id]);
        }

        $comment = trim((string)$this->request->getData('comment'));
        if ($comment === '') {
            $this->Flash->error('Correction comment is required.');
            return $this->redirect(['action' => 'view', $video->id]);
        }

        $Evaluations = $this->fetchTable('Evaluations');
        $Videos = $this->fetchTable('Videos');

        $Videos->getConnection()->transactional(function () use ($Evaluations, $Videos, $video, $comment) {
            $Evaluations->saveOrFail($Evaluations->newEntity([
                'video_id' => $video->id,
                'evaluator_id' => $this->currentUser()->id,
                'decision' => 'request_correction',
                'comment' => $comment,
            ]));
            $video->status = 'correction_requested';
            $Videos->saveOrFail($video);
        });

        $this->ActivityLog->record('update', 'Requested correction for video "' . $video->title . '"', 'Evaluations');
        $this->Flash->success('Correction request sent.');
        return $this->redirect(['action' => 'view', $video->id]);
    }

    public function approve($videoId)
    {
        $this->request->allowMethod(['post']);
        $video = $this->getOwnedVideoOrFail($videoId);

        if ($video->status === 'approved' || $video->locked_at !== null) {
            $this->Flash->error('This project has already been approved.');
            return $this->redirect(['action' => 'view', $video->id]);
        }

        $comment = trim((string)$this->request->getData('comment'));
        if ($comment === '') {
            $this->Flash->error('Approval comment is required.');
            return $this->redirect(['action' => 'view', $video->id]);
        }

        $Evaluations = $this->fetchTable('Evaluations');
        $Videos = $this->fetchTable('Videos');
        $now = date('Y-m-d H:i:s');

        $Videos->getConnection()->transactional(function () use ($Evaluations, $Videos, $video, $comment, $now) {
            $Evaluations->saveOrFail($Evaluations->newEntity([
                'video_id' => $video->id,
                'evaluator_id' => $this->currentUser()->id,
                'decision' => 'approve',
                'comment' => $comment,
            ]));
            $video->status = 'approved';
            $video->locked_at = $now;
            $video->locked_by = $this->currentUser()->id;
                        $video->is_published = 1;
            $Videos->saveOrFail($video);
        });

        $this->ActivityLog->record('approve', 'Approved & locked video "' . $video->title . '"', 'Evaluations');
        $this->Flash->success('Video approved and locked.');
        return $this->redirect(['action' => 'view', $video->id]);
    }

        public function allowResubmit($videoId)
    {
        $this->request->allowMethod(['post']);
        $video = $this->getOwnedVideoOrFail($videoId);

        $comment = trim((string)$this->request->getData('comment'));
        if ($comment === '') {
            $this->Flash->error('Reason / comment for allowing resubmission is required.');
            return $this->redirect(['action' => 'view', $video->id]);
        }

        $Evaluations = $this->fetchTable('Evaluations');
        $Videos = $this->fetchTable('Videos');

        $Videos->getConnection()->transactional(function () use ($Evaluations, $Videos, $video, $comment) {
            $Evaluations->saveOrFail($Evaluations->newEntity([
                'video_id' => $video->id,
                'evaluator_id' => $this->currentUser()->id,
                'decision' => 'request_correction',
                'comment' => '[Resubmission allowed] ' . $comment,
            ]));

            $video->status = 'correction_requested';
            $video->locked_at = null;
            $video->locked_by = null;
            $Videos->saveOrFail($video);
        });

        $this->ActivityLog->record(
            'update',
            'Allowed resubmission / unlocked video "' . $video->title . '"',
            'Evaluations'
        );

        $this->Flash->success('Resubmission allowed. The student can now update and resubmit the video.');
        return $this->redirect(['action' => 'view', $video->id]);
    }

    public function pdf()
    {
        $user = $this->currentUser();
        $lecturer = $this->fetchTable('Lecturers')
            ->find()
            ->where(['user_id' => $user->id])
            ->firstOrFail();

        $evaluations = $this->fetchTable('Evaluations')->find()
            ->contain(['Videos' => ['Classrooms'], 'Evaluators'])
            ->where(['Classrooms.lecturer_id' => $lecturer->id])
            ->orderBy(['Evaluations.created' => 'DESC'])
            ->all();

        return (new PdfExporter())->download(
            $this,
            'Lecturer/Evaluations/pdf',
            compact('evaluations'),
            'evaluations.pdf'
        );
    }

    private function getOwnedVideoOrFail($videoId)
    {
        $user = $this->currentUser();
        $lecturer = $this->fetchTable('Lecturers')
            ->find()
            ->where(['user_id' => $user->id])
            ->firstOrFail();

        $video = $this->fetchTable('Videos')->find()
            ->contain(['Classrooms'])
            ->where(['Videos.id' => $videoId])
            ->firstOrFail();

        if ((int)$video->classroom->lecturer_id !== (int)$lecturer->id) {
            $this->ActivityLog->record('denied', 'Attempted to access video from another class #' . $video->id, 'Evaluations');
            throw new ForbiddenException('You can only evaluate videos from your own classes.');
        }

        return $video;
    }
}