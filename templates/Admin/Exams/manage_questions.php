<main id="main" class="main">

    <div class="pagetitle">
        <div class="row mx-2">
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-lg-4">
                        <h1>Subject Name : <?= h($exams->subject->name) ?></h1>
                    </div>
                    <div class="col-lg-8">
                        <h1>Exam Name : <?= h($exams->title) ?></h1>
                    </div>
                </div>
            </div>
        </div>

        <?= $this->Form->create(null, ['url' => ['action' => 'manageQuestions', $exams->id]]) ?>

        <div class="card mt-4 mx-3">
            <div class="card-body">
                <div class="row divide-y mx-2 my-0 text-lg">
                    <?php foreach ($questions as $question) : ?>
                    <?php $checked = in_array($question->id, $examQuestionIds);  //dd($checked); ?>
                        <div class="flex py-2">
                            <div class="col-lg-1">
                                <?= $question->id ?>
                            </div>
                            <div class="col-lg-9">
                                <h2><?= $question->description ?></h2>
                            </div>
                            <div class="col-lg-2">
                                <?= $this->Form->checkbox('questions[' . $question->id . ']', ['class' => 'ms-3', 'checked' => $checked]); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                </div>
            </div>
        </div>

        <div class="flex mx-3 justify-end">
            <?= $this->Form->button('Save', ['class' => 'btn px-5 btn-success me-3 fw-semibold bg-[#198754]']) ?>
        </div>

        <?= $this->Form->end() ?>
    </div><!-- End Page Title -->

</main><!-- End #main -->