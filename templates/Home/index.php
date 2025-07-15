<div class="mx-auto">
    <h1 class="text-4xl text-center py-5">Exam Packages</h1>
</div>

<div class="row justify-center">
    <?php foreach ($exams as $exam) : ?>
        <div class="col-md-4 mb-4">
            <div class="card shadow-lg">
                <div class="card-body px-4">
                    <h5 class="card-title text-2xl"><?= h($exam->title) ?></h5>
                    <div class="flex justify-between">
                        <p class="card-text text-xl"><strong>Subject :</strong> <?= h($exam->subject->name) ?></p>
                        <p class="card-text text-xl pb-4"><strong>Totle Marks :</strong> <?= h($exam->total_marks) ?></p>
                    </div>

                    <a href="<?= $this->Url->build(['action' => 'view', $exam->id]) ?>" class="btn btn-primary text-lg px-5 float-end"><?= __('Start') ?></a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>