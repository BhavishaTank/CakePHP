<?php
$a_name = $this->request->getParam('controller');
// debug($a_name); exit;
?>
<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">
        <li class="nav-item">
            <a class="nav-link <?= $a_name == 'Dashboard' ? '' : 'collapsed' ?>" href="<?= $this->Url->build(['controller' => 'dashboard', 'action' => 'index']) ?>">
                <i class="bi bi-menu-button-wide"></i>
                <span>Dashboard</span>
            </a>
        </li><!-- End Manage Page Nav -->

        <li class="nav-item">
            <a class="nav-link <?= $a_name == 'Subjects' ? '' : 'collapsed' ?>" href="<?= $this->Url->build(['controller' => 'subjects', 'action' => 'index']) ?>">
                <i class="bi bi-file-earmark-bar-graph"></i>
                <span>Subjects</span>
            </a>
        </li><!-- End Questions Page Nav -->

        <li class="nav-item">
            <a class="nav-link <?= $a_name == 'Topics' ? '' : 'collapsed' ?>" href="<?= $this->Url->build(['controller' => 'topics', 'action' => 'index']) ?>">
                <i class="bi bi-geo-alt"></i>
                <span>Topics</span>
            </a>
        </li><!-- End Questions Page Nav -->

        <li class="nav-item">
            <a class="nav-link <?= $a_name == 'Questions' ? '' : 'collapsed' ?>" href="<?= $this->Url->build(['controller' => 'questions', 'action' => 'index']) ?>">
                <i class="bi bi-journal-text"></i>
                <span>Questions</span>
            </a>
        </li><!-- End Questions Page Nav -->

        <li class="nav-item">
            <a class="nav-link <?= $a_name == 'Exams' ? '' : 'collapsed' ?>" href="<?= $this->Url->build(['controller' => 'exams', 'action' => 'index']) ?>">
                <i class="bi bi-clipboard2-data"></i>
                <span>Exams</span>
            </a>
        </li><!-- End Questions Page Nav -->
    </ul>

</aside><!-- End Sidebar-->