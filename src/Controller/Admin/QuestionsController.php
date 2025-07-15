<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\Admin\AppController;
use Cake\Event\EventInterface;

/**
 * Questions Controller
 *
 * @property \App\Model\Table\QuestionsTable $Questions
 * @method \App\Model\Entity\Question[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class QuestionsController extends AppController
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
            'contain' => ['Subjects', 'Topics'],
        ];
        $questions = $this->paginate($this->Questions);

        $this->set(compact('questions'));
    }

    /**
     * View method
     *
     * @param string|null $id Question id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $question = $this->Questions->get($id, [
            'contain' => ['Subjects', 'Topics', 'Exams', 'QuestionOptions'],
        ]);

        $this->set(compact('question'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $question = $this->Questions->newEmptyEntity();
        $ans = $this->fetchTable('QuestionOptions');

        if ($this->request->is('post')) {

            $questionData = [
                'subject_id' => $this->request->getData('subject_id'),
                'topic_id' => $this->request->getData('topic_id'),
                'description' => $this->request->getData('description'),
                'marks' => $this->request->getData('marks'),

            ];
            $question = $this->Questions->patchEntity($question, $questionData);
            if ($this->Questions->save($question)) {
                $questionId = $question->id;

                foreach ($this->request->getData('answers') as $key => $answerText) {
                    $newAnswer1 = $ans->newEmptyEntity();

                    $newAnswer1->question_id = $questionId;
                    $newAnswer1->choice = $answerText;

                    if ($this->request->getData('correct') == ($key + 1)) {

                        $newAnswer1->is_correct = 1;
                    }
                    $ans->save($newAnswer1);
                }

                $this->Flash->success(__('The question has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The question could not be saved. Please, try again.'));
        }
        $subjects = $this->Questions->Subjects->find('list', ['limit' => 200])->all();
        $topics = $this->Questions->Topics->find('list', ['limit' => 200])->all();
        $exams = $this->Questions->Exams->find('list', ['limit' => 200])->all();
        $this->set(compact('question', 'subjects', 'topics', 'exams'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Question id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $this->loadModel('QuestionOptions');

        $question = $this->Questions->get($id, [
            'contain' => ['Exams', 'QuestionOptions'],
        ]);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            // dd($data);
            $question = $this->Questions->patchEntity($question, $data, [
                'associated' => ['QuestionOptions'],
                'validate' => false
            ]);

            if ($this->Questions->save($question)) {
                $answersData = [];

                foreach ($question->question_options as $key => $answerText) {

                    if ($data['correct'] == ($key + 1)) {
                        $answersData = [
                            'id' => $answerText->id,
                            'question_id' => $question->id,
                            'choice' => $data['answer'][$answerText->id],
                            'is_correct' => 1
                        ];
                    } else {
                        $answersData = [
                            'id' => $answerText->id,
                            'question_id' => $question->id,
                            'choice' => $data['answer'][$answerText->id],
                            'is_correct' => 0
                        ];
                    }

                    $answerEntity = $this->QuestionOptions->get($answerText->id);
                    $answerEntity = $this->QuestionOptions->patchEntity($answerEntity, $answersData);
                    $this->QuestionOptions->save($answerEntity);
                }

                $this->Flash->success(__('The question has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The question could not be saved. Please, try again.'));
        }
        $subjects = $this->Questions->Subjects->find('list', ['limit' => 200])->all();
        $topics = $this->Questions->Topics->find('list', ['limit' => 200])->all();
        $exams = $this->Questions->Exams->find('list', ['limit' => 200])->all();
        $this->set(compact('question', 'subjects', 'topics', 'exams'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Question id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->loadModel('QuestionOptions');

        $this->request->is(['post', 'delete']);

        $question = $this->Questions->get($id);

        if ($this->Questions->delete($question)) {

            $this->QuestionOptions->deleteAll(['question_id' => $id]);

            $this->Flash->success(__('The question has been deleted.'));
        } else {
            $this->Flash->error(__('The question could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
