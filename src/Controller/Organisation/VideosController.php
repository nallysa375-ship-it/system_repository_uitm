<?php
declare(strict_types=1);

namespace App\Controller\Organisation;

use App\Model\Entity\Offer;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Response;
use Cake\ORM\Query\SelectQuery;

/**
 * Organisation > Browse student projects.
 *
 * index()      - project cards + search + filters (year, category, tech stack, programme, sort)
 * bookmarks()  - same page, but only the projects this organisation bookmarked
 * view()       - one project: player, info, offer form
 * bookmark()   - POST: save / un-save a project
 * offer()      - POST: send an Internship / Contract offer
 *
 * Organisations only ever see projects that are APPROVED by the lecturer
 * AND published (videos.status = 'approved' and videos.is_published = 1).
 *
 * URL: /organisation/videos
 */
class VideosController extends AppController
{
    /** Sort key (query param `susun`) => ORDER BY */
    private const SORTS = [
        'newest' => ['Videos.submitted_at' => 'DESC', 'Videos.id' => 'DESC'],
        'oldest' => ['Videos.submitted_at' => 'ASC', 'Videos.id' => 'ASC'],
        'title' => ['Videos.title' => 'ASC'],
    ];

    /** Sort key => label in the dropdown */
    private const SORT_LABELS = [
        'newest' => 'Newest first',
        'oldest' => 'Oldest first',
        'title' => 'Title A-Z',
    ];

    /**
     * All published projects.
     *
     * @return void
     */
    public function index(): void
    {
        $this->listing(false);
    }

    /**
     * Only the bookmarked projects (uses the same page as index).
     *
     * @return void
     */
    public function bookmarks(): void
    {
        $this->listing(true);
        $this->viewBuilder()->setTemplate('index');
    }

    /**
     * One project.
     *
     * @param string|null $id Video id
     * @return void
     */
    public function view(?string $id = null): void
    {
        $video = $this->visibleVideos()
            ->contain(['Classrooms' => ['Lecturers' => ['Users']], 'Students' => ['Users']])
            ->where(['Videos.id' => $id])
            ->firstOrFail();

        $organisation = $this->currentOrganisation();
        $myOffers = $this->fetchTable('Offers')->find()
            ->where(['video_id' => $video->id, 'organisation_id' => $organisation->id])
            ->orderBy(['created' => 'DESC'])
            ->all();
        $isBookmarked = $this->fetchTable('Bookmarks')->exists([
            'video_id' => $video->id,
            'organisation_id' => $organisation->id,
        ]);

        // The "Offer Internship" / "Contract" buttons on the cards pre-select the type
        $type = (string)$this->request->getQuery('type');
        $selectedType = isset(Offer::types()[$type]) ? $type : Offer::TYPE_INTERNSHIP;

        $this->set(compact('video', 'myOffers', 'selectedType', 'isBookmarked'));
    }

    /**
     * Save / un-save a project (POST only).
     *
     * @param string|null $id Video id
     * @return \Cake\Http\Response
     */
    public function bookmark(?string $id = null): Response
    {
        $this->request->allowMethod(['post']);
        $video = $this->publishedVideos()->where(['Videos.id' => $id])->firstOrFail();
        $organisation = $this->currentOrganisation();

        $Bookmarks = $this->fetchTable('Bookmarks');
        $existing = $Bookmarks->find()
            ->where(['organisation_id' => $organisation->id, 'video_id' => $video->id])
            ->first();

        if ($existing !== null) {
            $Bookmarks->delete($existing);
            $this->Flash->success(__('Removed from your bookmarks.'));
        } else {
            $bookmark = $Bookmarks->newEmptyEntity();
            $bookmark->organisation_id = $organisation->id;
            $bookmark->video_id = $video->id;
            if ($Bookmarks->save($bookmark)) {
                $this->Flash->success(__('Saved to your bookmarks.'));
            } else {
                $this->Flash->error(__('Could not save the bookmark. Please try again.'));
            }
        }

        return $this->redirect($this->referer(['action' => 'index'], true));
    }

    /**
     * Send an offer (POST only).
     *
     * @param string|null $id Video id
     * @return \Cake\Http\Response
     */
    public function offer(?string $id = null): Response
    {
        $this->request->allowMethod(['post']);
        $video = $this->visibleVideos()->where(['Videos.id' => $id])->firstOrFail();
        $organisation = $this->currentOrganisation();

        $Offers = $this->fetchTable('Offers');
        $offer = $Offers->newEmptyEntity();
        $offer = $Offers->patchEntity($offer, [
            'type' => (string)$this->request->getData('type'),
            'message' => trim((string)$this->request->getData('message')),
        ]);

        if ($offer->getErrors()) {
            $this->Flash->error(__('Please choose an offer type and keep your message under 1000 characters.'));

            return $this->redirect(['action' => 'view', $video->id, '#' => 'offer']);
        }

        // One open offer per organisation + project + type (stops double clicks / spam)
        $already = $Offers->exists([
            'video_id' => $video->id,
            'organisation_id' => $organisation->id,
            'type' => $offer->type,
            'status' => Offer::STATUS_SENT,
        ]);
        if ($already) {
            $this->Flash->warning(__('You have already sent this kind of offer for this project.'));

            return $this->redirect(['action' => 'view', $video->id, '#' => 'offer']);
        }

        $offer->video_id = $video->id;
        $offer->organisation_id = $organisation->id;
        $offer->status = Offer::STATUS_SENT;

        if ($Offers->save($offer)) {
            $this->ActivityLog->record(
                'create',
                sprintf('Sent %s offer for project "%s"', $offer->type, $video->title),
                'Offers',
            );
            $this->Flash->success(__('Your offer has been sent.'));
        } else {
            $this->Flash->error(__('Your offer could not be sent. Please try again.'));
        }

        return $this->redirect(['action' => 'view', $video->id, '#' => 'offer']);
    }

    /**
     * The list page (used by index and bookmarks).
     *
     * @param bool $onlyBookmarks Show only this organisation's bookmarks
     * @return void
     */
    private function listing(bool $onlyBookmarks): void
    {
        $organisation = $this->currentOrganisation();
        $bookmarked = $this->fetchTable('Bookmarks')->find()
            ->where(['organisation_id' => $organisation->id])
            ->all()
            ->combine('video_id', 'video_id')
            ->toArray();

        $filters = $this->filters();

        $query = $this->visibleVideos();
        if ($onlyBookmarks) {
            $query->where(['Videos.id IN' => array_values($bookmarked) ?: [0]]);
        }
        if ($filters['q'] !== '') {
            $like = '%' . $filters['q'] . '%';
            $query->where(['OR' => [
                'Videos.title LIKE' => $like,
                'Videos.description LIKE' => $like,
                'Videos.category LIKE' => $like,
                'Videos.tech_stack LIKE' => $like,
                'Classrooms.course_code LIKE' => $like,
                'Classrooms.course_name LIKE' => $like,
            ]]);
        }
        if ($filters['year'] !== '') {
            $year = (int)$filters['year'];
            $query->where([
                'Videos.submitted_at >=' => sprintf('%04d-01-01 00:00:00', $year),
                'Videos.submitted_at <' => sprintf('%04d-01-01 00:00:00', $year + 1),
            ]);
        }
        if ($filters['category'] !== '') {
            $query->where(['Videos.category' => $filters['category']]);
        }
        if ($filters['tech'] !== '') {
            $query->where(['Videos.tech_stack LIKE' => '%' . $filters['tech'] . '%']);
        }
        if ($filters['programme'] !== '') {
            $query->where(['Students.programme' => $filters['programme']]);
        }
        $query->orderBy(self::SORTS[$filters['susun']]);

        $videos = $this->paginate($query, ['limit' => 9]);

        // Options for the filter dropdowns
        $years = [];
        foreach ($this->publishedVideos()->select(['Videos.submitted_at'])->all() as $row) {
            $y = $row->submitted_at->format('Y');
            $years[$y] = $y;
        }
        krsort($years);

        $categories = $this->publishedVideos()
            ->select(['Videos.category'])
            ->where(['Videos.category IS NOT' => null, 'Videos.category !=' => ''])
            ->distinct()
            ->orderBy(['Videos.category' => 'ASC'])
            ->all()
            ->combine('category', 'category')
            ->toArray();

        // tech_stack is free text like "PHP, MySQL, Bootstrap" -> one option per word
        $techs = [];
        $rows = $this->publishedVideos()->select(['Videos.tech_stack'])->where(['Videos.tech_stack IS NOT' => null])->all();
        foreach ($rows as $row) {
            foreach (explode(',', (string)$row->tech_stack) as $item) {
                $item = trim($item);
                if ($item !== '') {
                    $techs[$item] = $item;
                }
            }
        }
        ksort($techs, SORT_NATURAL | SORT_FLAG_CASE);

        $programmes = $this->fetchTable('Students')->find()
            ->select(['programme'])
            ->where(['programme IS NOT' => null, 'programme !=' => ''])
            ->distinct()
            ->orderBy(['programme' => 'ASC'])
            ->all()
            ->combine('programme', 'programme')
            ->toArray();

        $sorts = self::SORT_LABELS;
        $hasFilters = $filters['q'] !== '' || $filters['year'] !== '' || $filters['category'] !== ''
            || $filters['tech'] !== '' || $filters['programme'] !== '' || $filters['susun'] !== 'newest';
        $bookmarkCount = count($bookmarked);

        $this->set(compact(
            'videos',
            'filters',
            'hasFilters',
            'years',
            'categories',
            'techs',
            'programmes',
            'sorts',
            'bookmarked',
            'bookmarkCount',
            'onlyBookmarks',
        ));
    }

    /**
     * Published projects, no joins (used for dropdown options).
     *
     * @return \Cake\ORM\Query\SelectQuery
     */
    private function publishedVideos(): SelectQuery
    {
        return $this->fetchTable('Videos')->find()
            ->where(['Videos.status' => 'approved', 'Videos.is_published' => 1]);
    }

    /**
     * Published projects with class + student joined (used by the pages).
     *
     * @return \Cake\ORM\Query\SelectQuery
     */
    private function visibleVideos(): SelectQuery
    {
        return $this->publishedVideos()->contain(['Classrooms', 'Students']);
    }

    /**
     * The organisation row of the logged-in user.
     *
     * @return \App\Model\Entity\Organisation
     */
    private function currentOrganisation()
    {
        $organisation = $this->fetchTable('Organisations')->find()
            ->where(['user_id' => $this->currentUser()->id])
            ->first();
        if ($organisation === null) {
            throw new ForbiddenException('No organisation profile found for this account.');
        }

        return $organisation;
    }

    /**
     * Clean search values from the query string.
     *
     * @return array{q: string, year: string, category: string, tech: string, programme: string, susun: string}
     */
    private function filters(): array
    {
        $year = $this->queryString('year', 4);
        $susun = $this->queryString('susun', 10);

        return [
            'q' => $this->queryString('q', 100),
            'year' => preg_match('/^\d{4}$/', $year) === 1 ? $year : '',
            'category' => $this->queryString('category', 60),
            'tech' => $this->queryString('tech', 60),
            'programme' => $this->queryString('programme', 100),
            'susun' => isset(self::SORTS[$susun]) ? $susun : 'newest',
        ];
    }

    /**
     * @param string $key Query string key
     * @param int $max Max length
     * @return string
     */
    private function queryString(string $key, int $max): string
    {
        $value = $this->request->getQuery($key);

        return is_scalar($value) ? mb_substr(trim((string)$value), 0, $max) : '';
    }
}
