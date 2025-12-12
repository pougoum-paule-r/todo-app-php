<!-- views/todo/form.php -->
<style>
    .form-add-task {
        max-width: 450px;
        margin: 0 auto 1rem;
    }
    .form-add-task .card-body {
        padding: 1rem !important;
    }
    .form-add-task .card-title {
        font-size: 1rem;
        margin-bottom: 0.75rem !important;
    }
    .form-add-task .input-group {
        gap: 0.5rem;
    }
    .form-add-task input {
        font-size: 0.95rem;
        padding: 0.5rem 0.75rem !important;
    }
    .form-add-task .input-group-text {
        padding: 0.5rem !important;
        font-size: 0.9rem;
    }
    .form-add-task button {
        padding: 0.5rem 0.75rem !important;
        font-size: 0.9rem !important;
    }
</style>

<div class="card shadow-sm border-0 form-add-task">
    <div class="card-body">
        <h5 class="card-title text-primary">
            <i class="bi bi-plus-circle me-2"></i>Ajouter une tâche
        </h5>
        
        <form method="POST" class="row g-2">
            <div class="col-12 col-sm-9">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-pencil text-primary"></i>
                    </span>
                    <input type="text" 
                           name="title" 
                           class="form-control border-start-0 ps-0" 
                           placeholder="Ex: Acheter du lait et du riz..." 
                           required         
                           autofocus>
                </div>
            </div>
            <div class="col-12 col-sm-3">
                <button type="submit" 
                        name="action" 
                        value="new" 
                        class="btn btn-primary w-100">
                    <i class="bi bi-plus-lg me-1"></i>Ajouter
                </button>
            </div>
        </form>
    </div>
</div>