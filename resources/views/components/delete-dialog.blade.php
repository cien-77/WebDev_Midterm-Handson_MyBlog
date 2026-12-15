<div class="modal fade" id="deleteDialog" tabindex="-1" aria-labelledby="deleteDialogTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteDialogTitle">Delete item?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0" id="deleteDialogMessage">Are you sure you want to delete this item?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteDialogForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" id="deleteDialogSubmit">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const dialog = document.getElementById('deleteDialog');
        if (!dialog || dialog.dataset.bound === '1') {
            return;
        }
        dialog.dataset.bound = '1';

        const titleEl = document.getElementById('deleteDialogTitle');
        const messageEl = document.getElementById('deleteDialogMessage');
        const submitEl = document.getElementById('deleteDialogSubmit');
        const formEl = document.getElementById('deleteDialogForm');

        dialog.addEventListener('show.bs.modal', function (event) {
            const trigger = event.relatedTarget;
            if (!trigger) {
                return;
            }

            titleEl.textContent = trigger.dataset.title || 'Delete item?';
            messageEl.textContent = trigger.dataset.message || 'Are you sure you want to delete this item?';
            submitEl.textContent = trigger.dataset.button || 'Delete';
            formEl.setAttribute('action', trigger.dataset.action || '');
        });
    });
</script>