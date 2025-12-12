<!-- views/todo/navbar.php -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark
 mb-4 shadow">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <i class="bi bi-check2-circle fs-4 me-2"></i>
            <span class="fs-5 fw-bold">TodoApp</span>
        </a>
        
        <div class="navbar-text">
            <span class="badge bg-light text-dark rounded-pill p-2">
                <i class="bi bi-list-task me-1"></i>
                <?php echo $stats['total']; ?> tâche(s)
                <span class="ms-2 text-success">
                    <i class="bi bi-check-circle me-1"></i><?php echo $stats['done']; ?>
                </span>
            </span>
        </div>
    </div>
</nav>