<?php if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) { http_response_code(404); exit; } ?>
<div class="modal fade" id="delete-modal" data-bs-backdrop="static" data-bs-keyboard="false"
     tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="fa-solid fa-trash-can text-danger"></i>
                    Excluir cadastro
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Deseja realmente excluir este usuário?</p>
                <small class="text-secondary">Essa ação não poderá ser desfeita.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">
                    Cancelar
                </button>
                <form action="delete.php" method="post" class="m-0"><?= csrf_field() ?><input type="hidden" name="id" id="delete-id"><button id="confirm" type="submit" class="btn btn-danger" disabled>
                    <i class="fa-solid fa-trash"></i> Excluir
                </button></form>
            </div>
        </div>
    </div>
</div>
