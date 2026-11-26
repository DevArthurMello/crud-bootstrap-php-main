document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('delete-modal');
    if (modal) modal.addEventListener('show.bs.modal', function (event) {
        const id = event.relatedTarget?.dataset.customer || event.relatedTarget?.dataset.usuario || event.relatedTarget?.dataset.animal || '';
        modal.querySelector('#delete-id').value = id;
        modal.querySelector('#confirm').disabled = !/^\d+$/.test(id);
        modal.querySelector('.modal-title').textContent = 'Excluir cadastro #' + id;
    });
    const foto = document.getElementById('foto'), preview = document.getElementById('imgPreview');
    if (foto && preview) foto.addEventListener('change', function () {
        const file = foto.files[0]; if (!file) return;
        if (!['image/jpeg','image/png','image/gif'].includes(file.type) || file.size > 5000000) { foto.value=''; alert('Selecione JPG, PNG ou GIF de até 5 MB.'); return; }
        const reader = new FileReader(); reader.onload = () => { preview.src=reader.result; }; reader.readAsDataURL(file);
    });
    document.querySelectorAll('[data-auto-dismiss]').forEach(el => setTimeout(() => { if (el.isConnected && window.bootstrap) bootstrap.Alert.getOrCreateInstance(el).close(); }, Number(el.dataset.autoDismiss)));
});