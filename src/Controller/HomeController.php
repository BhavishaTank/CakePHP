<?php

declare (strict_types = 1);

namespace App\Controller;

use App\Controller\AppController;
use Cake\Event\EventInterface;

/**
 * Answers Controller
 *
 * @property \App\Model\Table\AnswersTable $Answers
 * @method \App\Model\Entity\Answer[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class HomeController extends AppController
{
    public function beforeFilter(EventInterface $event)
    {
        //this layout work all method in this controller
        $this->viewBuilder()->setLayout('dashboard');
    }

    public function index()
    {
        $this->loadModel('Exams');
        $this->loadModel('ExamQuestions');

        $session = $this->request->getSession();
       
        $session->delete('response');

        $exams = $this->Exams->find('all')
            ->contain(['Subjects'])
            ->matching('ExamQuestions.Questions')
            ->select([
                'Exams.id',
                'Exams.title',
                'Subjects.name',
                'total_marks' => 'SUM(Questions.marks)'
            ])
            ->group('Exams.id')
            ->all();

        $this->set('exams', $exams);
    }

    /**
     * @param $id
     * @param $questionNo
     * @return mixed
     */
    public function view($id, $questionNo = 1)
    {
        $this->loadModel('Exams');
        $this->loadModel('ExamQuestions');
        $this->loadModel('Questions');
        $this->loadModel('QuestionOptions');

        $session = $this->request->getSession();

        $exam = $this->Exams->find()
            ->where(['Exams.id' => $id])
            ->contain(['Subjects'])
            ->firstOrFail();

        $examQuestions = $this->ExamQuestions->find()
            ->where(['ExamQuestions.exam_id' => $id])
            ->contain(['Questions.QuestionOptions'])
            ->offset($questionNo - 1)
            ->firstOrFail();

        $totalQuestions = $this->ExamQuestions->find()
            ->where(['ExamQuestions.exam_id' => $id])
            ->count();

        $totalMarks = $this->ExamQuestions->find()
            ->contain(['Questions'])
            ->where(['ExamQuestions.exam_id' => $id])
            ->sumOf('Questions.marks');

        $response = $session->read('response');

        if ($this->request->is('post')) {
            $data = $this->request->getData();

            $selectedOptionIds = $this->request->getData('question');

            foreach ($selectedOptionIds as $questionId => $answerId) {
                $response[$questionId] = $answerId;

                $session->write('response', $response);
            }

            if ($questionNo < $totalQuestions) {
                return $this->redirect(['action' => 'view', $id, $questionNo + 1]);
            } else {
                return $this->redirect(['action' => 'submit', $id]);
            }
        }

        $this->set(compact('exam', 'totalQuestions', 'totalMarks', 'examQuestions', 'questionNo'));
    }

    /**
     * @param $examId
     */
    public function submit($examId)
    {
        $this->loadModel('Exams');
        $this->loadModel('ExamQuestions');
        $this->loadModel('Questions');
        $this->loadModel('QuestionOptions');

        $session = $this->request->getSession();
        // Delete the remaining time from local storage
        echo '<script>localStorage.removeItem("remainingTime");</script>';

        $exam = $this->Exams->get($examId, ['contain' => 'ExamQuestions.Questions.QuestionOptions']);
        $response = $session->read('response');

        $totalMarks = 0;

        foreach ($exam->exam_questions as $examQuestion) {
            $question = $examQuestion->question;

            if (isset($response[$question->id])) {
                $selectedOptionId = $response[$question->id];

                foreach($question->question_options as $options){
                    if($options->id == $selectedOptionId){
                        $selectedOption = $options;

                        if ($selectedOption && $selectedOption->is_correct) {
                            $totalMarks += $question->marks;
                        }
                        else{
                            $totalMarks - $question->marks;
                        }
                    }
                }
            }
        }
        
        $this->set(compact('exam', 'response', 'totalMarks'));
    }
}
