<div class="container bg-[black] rounded-[32px] p-10 my-10 w-8/12 h-64">
    <div class="row h-full items-center mx-5">
        <div class="col-lg-6">
            <h1 class="text-white text-3xl font-semibold pb-4"><?= h($exam->title) ?></h1>
            <h1 class="text-white text-xl">Attempting Questions <?= h($questionNo) ?>/<?= h($totalQuestions) ?></h1>
        </div>
        <div class="col-lg-6">
            <div class="bg-white rounded-3xl h-24">
                <div class="row h-full items-center mx-4">
                    <div class="col-lg">
                        <h1 class="text-xl font-semibold">Time Left : <span id="timer"></span></h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?= $this->Form->create() ?>
<div class="container bg-[white] rounded-[32px] p-10 my-10 w-8/12 h-60">

    <h2 class="text-xl pb-3 font-semibold"><?= $examQuestions->question->description ?></h2>

    <?php foreach ($examQuestions->question->question_options as $answer) : ?>
        <div class="form-check text-lg ">
            <input class="form-check-input" type="radio" name="question[<?= $examQuestions->question->id ?>]" value="<?= $answer->id ?>" id="option<?= $answer->id ?>">
            <?= h($answer->choice) ?>
        </div>
    <?php endforeach; ?>

    <?= $this->Form->hidden('exam_id', ['value' => $exam->id]) ?>
    <?= $this->Form->hidden('question_id', ['value' => $examQuestions->question->id]) ?>
</div>

<div class="container bg-[white] rounded-3xl p-6 w-8/12">
    <div class="flex justify-end mr-10">
        <?php if ($questionNo > 1) : ?>
            <a href="<?= $this->Url->build(['action' => 'view', $exam->id, $questionNo - 1]) ?>" class="border-2 rounded py-2 px-4 text-slate-500 border-slate-400 text-slate-500 font-semibold mr-52"><i class="bi bi-chevron-left"></i> Previous</a>
        <?php endif; ?>

        <?php if ($questionNo < $totalQuestions) : ?>

            <button class="border-2 rounded py-2 px-4 text-slate-500 border-slate-400 text-slate-500 font-semibold">Next <i class="bi bi-chevron-right"></i></button>

        <?php else : ?>
            <?= $this->Form->button("Submit", ['class' => 'border-2 rounded py-2 px-4 text-[#198754] border-[#198754] px-5 font-semibold']) ?>
        <?php endif; ?>
    </div>
</div>
<?= $this->Form->end() ?>

<script>
    var duration = <?= $exam->duration ?>;

    var remainingTime = localStorage.getItem("remainingTime");
    if (remainingTime) {
        var totalSeconds = parseInt(remainingTime);
    } else {
        var totalSeconds = duration * 60;

        localStorage.setItem("remainingTime", totalSeconds.toString());
    }

    var timer = setInterval(function() {
        var minutes = Math.floor(totalSeconds / 60);
        var seconds = totalSeconds % 60;

        document.getElementById("timer").innerHTML = minutes + " Min " + seconds + " Sec ";

        if (totalSeconds < 0) {
            clearInterval(timer);
            // alert("Time's up!");
            window.location.href = "<?= $this->Url->build(['controller' => 'Home', 'action' => 'submit', $exam->id]) ?>";
        }

        totalSeconds -= 1;

        localStorage.setItem("remainingTime", totalSeconds.toString());
    }, 1000);
</script>