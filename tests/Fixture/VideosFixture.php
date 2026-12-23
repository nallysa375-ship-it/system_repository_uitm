<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * VideosFixture
 */
class VideosFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'classroom_id' => 1,
                'student_id' => 1,
                'title' => 'Lorem ipsum dolor sit amet',
                'description' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'video_path' => 'Lorem ipsum dolor sit amet',
                'thumbnail_path' => 'Lorem ipsum dolor sit amet',
                'status' => 'Lorem ipsum dolor sit amet',
                'is_published' => 1,
                'submitted_at' => '2026-12-24 00:04:43',
                'locked_at' => '2026-12-24 00:04:43',
                'locked_by' => 1,
                'created' => '2026-12-24 00:04:43',
                'modified' => '2026-12-24 00:04:43',
            ],
        ];
        parent::init();
    }
}
