<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ExamQuestionsFixture
 */
class ExamQuestionsFixture extends TestFixture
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
                'exam_id' => 1,
                'question_id' => 1,
                'sort_order' => 1,
                'created' => '2023-03-20 06:42:16',
                'modified' => '2023-03-20 06:42:16',
            ],
        ];
        parent::init();
    }
}
