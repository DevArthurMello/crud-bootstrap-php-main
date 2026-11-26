<?php if (!empty($_SESSION['message'])): $type=$_SESSION['type'] ?? 'info'; ?>
<div class="alert alert-<?= e(in_array($type,['success','danger','warning','info'],true)?$type:'info') ?> alert-dismissible fade show custom-alert mb-4" role="alert" <?= $type==='success'?'data-auto-dismiss="4000"':'' ?>>
  <div class="alert-icon"><i class="fa-solid <?= $type==='success'?'fa-circle-check':'fa-circle-info' ?>"></i></div>
  <div><?= e($_SESSION['message']) ?></div><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
</div>
<?php clear_messages(); endif; ?>