<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Question Entity
 *
 * @property int $id
 * @property int $subject_id
 * @property int $topic_id
 * @property string $description
 * @property int $marks
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 *
 * @property \App\Model\Entity\Subject $subject
 * @property \App\Model\Entity\Topic $topic
 * @property \App\Model\Entity\QuestionOption[] $question_options
 * @property \App\Model\Entity\Exam[] $exam
 */
class Question extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected $_accessible = [
        'subject_id' => true,
        'topic_id' => true,
        'description' => true,
        'marks' => true,
        'created' => true,
        'modified' => true,
        'subject' => true,
        'topic' => true,
        'question_options' => true,
        'exams' => true,
    ];
}
