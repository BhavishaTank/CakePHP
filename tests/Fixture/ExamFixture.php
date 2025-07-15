<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ExamFixture
 */
class ExamFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public $table = 'exam';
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
                'created' => '2023-03-17 12:38:52',
                'modified' => '2023-03-17 12:38:52',
            ],
        ];
        parent::init();
    }
}
