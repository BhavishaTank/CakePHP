<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\Admin\AppController;
use Cake\Event\EventInterface;

/**
 * Exams Controller
 *
 * @method \App\Model\Entity\Exam[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class ExamsController extends AppController
{
    public function beforeFilter(EventInterface $event)
    {
        //this layout work all method in this controller
        $this->viewBuilder()->setLayout('admin');
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Subjects'],
        ];

        $exams = $this->paginate($this->Exams);

        $this->set(compact('exams'));
    }

    /**
     * View method
     *
     * @param string|null $id Exam id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $exam = $this->Exams->get($id, [
            'contain' => [],
        ]);

        $this->set(compact('exam'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $exam = $this->Exams->newEmptyEntity();
        if ($this->request->is('post')) {
            $exam = $this->Exams->patchEntity($exam, $this->request->getData());
            if ($this->Exams->save($exam)) {
                $this->Flash->success(__('The exam has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The exam could not be saved. Please, try again.'));
        }
        $subjects = $this->Exams->Subjects->find('list', ['limit' => 200])->all();
        $this->set(compact('exam', 'subjects'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Exam id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $exam = $this->Exams->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $exam = $this->Exams->patchEntity($exam, $this->request->getData());
            if ($this->Exams->save($exam)) {
                $this->Flash->success(__('The exam has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The exam could not be saved. Please, try again.'));
        }
        $subjects = $this->Exams->Subjects->find('list', ['limit' => 200])->all();
        $this->set(compact('exam', 'subjects'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Exam id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $exam = $this->Exams->get($id);
        if ($this->Exams->delete($exam)) {
            $this->Flash->success(__('The exam has been deleted.'));
        } else {
            $this->Flash->error(__('The exam could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function manageQuestions($id = null)
    {

        $this->loadModel('Questions');
        $this->loadModel('Subjects');
        $this->loadModel('ExamQuestions');

        $exams = $this->Exams->get($id, [
            'contain' => ['Subjects', 'ExamQuestions'],
        ]);

        $subject = $this->Exams->Subjects->get($id);

        $questions = $this->Questions->find()
            ->where(['subject_id' => $subject->id])
            ->toArray();

        $examQuestionIds = $this->Exams->ExamQuestions
            ->find('list', ['valueField' => 'question_id'])
            ->where(['exam_id' => $id])
            ->toArray();

        if ($this->request->is('post', 'put')) {
            $data = $this->request->getData();

            $this->Exams->ExamQuestions->deleteAll(['exam_id' => $id]);

            $examQuestions = [];
            $num = 1;
            foreach ($data['questions'] as $questionId => $selected) {
                if ($selected) {
                    $examQuestions[] = [
                        'exam_id' => $id,
                        'question_id' => $questionId,
                        'sort_order' => $num,
                    ];
                }
                $num++;
            }

            $examQuestionsTable = $this->Exams->ExamQuestions;
            $entities = $examQuestionsTable->newEntities($examQuestions);

            if ($examQuestionsTable->saveMany($entities)) {
                $this->Flash->success(__('The exam questions have been saved.'));

                return $this->redirect(['action' => 'index']);
            } else {
                $this->Flash->error(__('The exam questions could not be saved. Please, try again.'));
            }
        }

        $this->set(compact('exams', 'questions', 'subject', 'examQuestionIds'));
    }
};
