<div class="container bg-[white] rounded-3xl p-6 mb-10 w-8/12 text-center">
    <h2 class="text-4xl font-semibold pb-4"><?= $exam->title ?></h2>
    <h2 class="text-4xl font-semibold">Total Score : <?= $totalMarks ?> Marks</h2>
</div>

<div class="container bg-[white] rounded-3xl p-6 w-8/12">
    <?php foreach ($exam->exam_questions as $examQuestion) : ?>
        <?php $question = $examQuestion->question; ?>

        <div class="p-2">
            <h3 class="text-2xl font-semibold"><?= $question->description ?></h3>
            <?php foreach ($question->question_options as $questionOption) :
                $isSelected = isset($response[$question->id]) &&
                $response[$question->id] == $questionOption->id;

                $isCorrect = $questionOption->is_correct;
                $bgColor = $isSelected ? ($isCorrect ? 'bg-green-500' : 'bg-red-500') : 'none'; ?>

                <div class="py-2 px-4 <?= $bgColor ?>">
                    <?= $questionOption->choice ?>
                    <?php if ($questionOption->is_correct) : ?>
                        <span class="text-green-500 font-semibold">(Correct)</span>
                    <?php endif; ?>
                </div>
                
            <?php endforeach;?>
            <?php if (!$isSelected = isset($response[$question->id])) : ?>
                        <h1 class="text-red-500 font-semibold"><i class="bi bi-exclamation-triangle-fill text-red-500"></i> You did not answer this question</h1>
                    <?php endif; ?>
            <div class="float-end ">
                <h1 class="text-lg"><?= $question->marks ?> Marks</h1>
            </div>
        </div>
    <?php endforeach; ?>
</div>