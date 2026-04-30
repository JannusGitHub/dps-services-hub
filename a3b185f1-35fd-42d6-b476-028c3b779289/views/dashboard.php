<?php
    //if (!isset($_SESSION['user']) || $_SESSION['user']['usertype'] !== 'admin') {
    if (!isset($_SESSION['user'])) {
        header('Location: index.php');
        exit();
    }
    require 'shared/header.php';
?>

<main class="admin-page dashboard d-flex flex-nowrap">
    <?php require 'shared/menu.php'; ?>
    <div id="main-content" class="p-3">
        <h2 class="display-6">Dashboard</h2>
        <hr>
    </div>
</main>
<body>
    <script src="../dist/bundle.min.js"></script>
</body>
</html>
