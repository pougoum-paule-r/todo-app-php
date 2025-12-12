<!-- views/todo/list.php -->
<style>
    .list-tasks-container {
        max-width: 900px;
        margin: 0 auto;
    }
    .list-tasks-container .card-header {
        padding: 1.25rem !important;
    }
    .list-tasks-container .card-title {
        font-size: 1.1rem;
        margin-bottom: 0 !important;
    }
    .list-tasks-container .list-group-item {
        padding: 1rem 1.5rem !important;
    }
    .list-tasks-container .btn-sm {
        padding: 0.4rem 0.75rem !important;
        font-size: 0.85rem !important;
    }
    .list-tasks-container .btn-group {
        gap: 0.5rem;
    }
    .list-tasks-container i.bi-inbox {
        font-size: 2.5rem !important;
    }
</style>

<div class="card shadow-sm border-0 list-tasks-container">
    <div class="card-header bg-white border-0">
        <h5 class="card-title">
            <i class="bi bi-card-checklist text-secondary me-2"></i>
            Liste des tâches
            <span class="badge bg-secondary ms-2"><?php echo $stats['total']; ?></span>
        </h5>
    </div>
    
    <div class="card-body p-0">
        <?php if (empty($taches)): ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox text-muted"></i>
                <h6 class="text-muted mt-3">Aucune tâche à afficher</h6>
                <p class="text-muted small">Commencez par ajouter une tâche ci-dessus</p>
            </div>
        <?php else: ?>
            <div class="list-group list-group-flush">
                <?php foreach ($taches as $tache): ?>
                    <div class="list-group-item border-0
                        <?php echo $tache['done'] ? 'list-group-item-success' : 'list-group-item-warning'; ?>">
                        
                        <div class="d-flex justify-content-between align-items-center border-bottom pb-2 ">
                            <!-- Titre et date -->
                            <div class="d-flex align-items-center">
                                <?php if ($tache['done']): ?>
                                    <i class="bi bi-check-circle-fill text-primary fs-5 me-3"></i>
                                    <span class="text-decoration-line-through text-muted">
                                        <?php echo htmlspecialchars($tache['title']); ?>
                                    </span>
                                <?php else: ?>
                                    <i class="bi bi-circle text-warning fs-5 me-3"></i>
                                    <span><?php echo htmlspecialchars($tache['title']); ?></span>
                                <?php endif; ?>
                                
                                <!-- <small class="text-muted ms-3">
                                    <i class="bi bi-clock me-1"></i>
                                    <?php echo date('d/m H:i', strtotime($tache['created_at'])); ?>
                                </small> -->
                            </div>
                            
                            <!-- Boutons actions -->
                            <div class="btn-group" role="group">
                                <!-- Bouton Toggle -->
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="id" value="<?php echo $tache['id']; ?>">
                                    <button type="submit" 
                                            name="action" 
                                            value="toggle"
                                            class="btn btn-sm 
                                                <?php echo $tache['done'] ? 'btn-outline-warning' : 'btn-outline-primary'; ?>"
                                            title="<?php echo $tache['done'] ? 'Marquer non terminée' : 'Marquer terminée'; ?>">
                                        <?php if ($tache['done']): ?>
                                            <i class="bi bi-arrow-counterclockwise"></i> Annuler
                                        <?php else: ?>
                                            <i class="bi bi-check"></i> Terminer
                                        <?php endif; ?>
                                    </button>
                                </form>
                                
                                <!-- Bouton Supprimer -->
                                <form method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirm('Supprimer cette tâche ?');">
                                    <input type="hidden" name="id" value="<?php echo $tache['id']; ?>">
                                    <button type="submit" 
                                            name="action" 
                                            value="delete"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>