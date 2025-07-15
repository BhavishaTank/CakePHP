<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>

    <!-- <?= $this->Html->image('/assets/img/favicon.png') ?>
    <?= $this->Html->image('/assets/img/apple-touch-icon.png') ?> -->

    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js" integrity="sha512-STof4xm1wgkfm7heWqFJVn58Hm3EtS31XFaagaa8VMReCXAkQnJZ+jEy8PCC/iT18dFy95WcExNHFTqLyp72eQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.13.3/js/jquery.dataTables.min.js"></script>

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.3/css/jquery.dataTables.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">

    <script src="https://cdn.tailwindcss.com"></script>

    <?= $this->Html->css('/assets/css/style.css') ?>
    <?= $this->Html->css('/assets/vendor/simple-datatables/style.css') ?>
    <?= $this->Html->css('/assets/vendor/quill/quill.bubble.css') ?>
    <?= $this->Html->css('/assets/vendor/quill/quill.snow.css') ?>
    <?= $this->Html->css('/assets/vendor/boxicons/css/boxicons.min.css') ?>
    <?= $this->Html->css('/assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>
    <?= $this->Html->css('/assets/vendor/bootstrap/css/bootstrap.min.css') ?>

    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>

    <script src="https://cdn.ckeditor.com/ckeditor5/36.0.1/classic/ckeditor.js"></script>

    <?= $this->Html->meta('icon') ?>

    <style>
        /* .ck.ck-editor__editable_inline[dir=ltr] {
            height: 300px;
        } */

        .error-message {
            color: red;
        }
    </style>

</head>

<body>
    <?php
    echo $this->element('header');
    ?>

    <?php
    echo $this->element('sidebar');
    ?>
       
    <?php
    // echo $this->Flash->render();
    echo $this->fetch('content');
    ?>

    <?php
    echo $this->element('footer');
    ?>
</body>

</html>