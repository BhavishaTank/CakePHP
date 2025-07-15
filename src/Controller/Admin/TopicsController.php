<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\Admin\AppController;
use Cake\Event\EventInterface;

/**
 * Topics Controller
 *
 * @property \App\Model\Table\TopicsTable $Topics
 * @method \App\Model\Entity\Topic[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class TopicsController extends AppController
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
        $topics = $this->paginate($this->Topics);

        $this->set(compact('topics'));
    }

    /**
     * View method
     *
     * @param string|null $id Topic id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $this->loadModel('Questions');

        $topics = $this->Topics->get($id, [
            'contain' => ['Subjects', 'Questions'],
        ]);

        $this->set(compact('topics'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $topic = $this->Topics->newEmptyEntity();

        if ($this->request->is('post')) {
            $topic = $this->Topics->patchEntity($topic, $this->request->getData());
            if ($this->Topics->save($topic)) {
                $this->Flash->success(__('The topic has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The topic could not be saved. Please, try again.'));
        }
        $subjects = $this->Topics->Subjects->find('list', ['limit' => 200])->all();
        $this->set(compact('topic', 'subjects'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Topic id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $topic = $this->Topics->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $topic = $this->Topics->patchEntity($topic, $this->request->getData());
            if ($this->Topics->save($topic)) {
                $this->Flash->success(__('The topic has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The topic could not be saved. Please, try again.'));
        }
        $subjects = $this->Topics->Subjects->find('list', ['limit' => 200])->all();
        $this->set(compact('topic', 'subjects'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Topic id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $topic = $this->Topics->get($id);
        if ($this->Topics->delete($topic)) {
            $this->Flash->success(__('The topic has been deleted.'));
        } else {
            $this->Flash->error(__('The topic could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function getBySubject()
    {
        $this->autoRender = false;
        $subjectId = $this->request->getQuery('subjectId');
        $topics = $this->Topics->find()->where(['subject_id' => $subjectId])->toArray();

        $this->response = $this->response->withType('application/json');
        $this->response->getBody()->write(json_encode(['topics' => $topics]));
        return $this->response;
    }

    public function deleteQuestion($id = null)
    {
        $this->loadModel('Questions');
        $this->loadModel('QuestionOptions');

        $this->request->allowMethod(['post', 'delete']);
        $question = $this->Questions->get($id);
        $topic_id = $question->topic_id;

        if ($this->Questions->delete($question)) {

            $this->QuestionOptions->deleteAll(['question_id' => $id]);
            
            $this->Flash->success(__('The question has been deleted.'));
        } else {
            $this->Flash->error(__('The question could not be deleted. Please, try again.'));
        }

        return $this->redirect(['controller' => 'Topics', 'action' => 'view', $topic_id]);
    }

    public function addQuestion($topicId = null)
    {
        $this->loadModel('Questions');
        $this->loadModel('Subjects');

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

                $this->Flash->success(__('The topic has been saved.'));

                return $this->redirect(['controller' => 'Topics', 'action' => 'view', $topicId]);
            }
            $this->Flash->error(__('The topic could not be saved. Please, try again.'));
        }
        $topic = $this->Questions->Topics->get($topicId);
        $subject = $this->Subjects->find()
            ->contain(['Topics'])
            ->where(['id' => $topic->id])
            ->first();
        $this->set(compact('topic', 'question', 'subject'));

        // Pass the subject ID to the view
        $this->set('topicId', $topicId);
    }
}
