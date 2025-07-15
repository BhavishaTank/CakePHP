<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ExamsFixture
 */
class ExamsFixture extends TestFixture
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
                'title' => 'Lorem ipsum dolor sit amet',
                'duration' => 1,
                'created' => '2023-03-20 06:46:31',
                'modified' => '2023-03-20 06:46:31',
            ],
        ];
        parent::init();
    }
}
