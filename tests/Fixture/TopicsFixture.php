<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * TopicsFixture
 */
class TopicsFixture extends TestFixture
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
                'subject_id' => 1,
                'name' => 'Lorem ipsum dolor sit amet',
                'created' => '2023-03-17 10:32:49',
                'modified' => '2023-03-17 10:32:49',
            ],
        ];
        parent::init();
    }
}
