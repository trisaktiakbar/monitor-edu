<div class="modal fade" id="logOutModal" tabindex="-1" aria-labelledby="logOutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="logOutModalLabel">Log Out</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to log out ?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <a :href="route('logout')" class="btn btn-primary"
                        onclick="event.preventDefault();
                    this.closest('form').submit();">Log Out</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // const alertModal = new bootstrap.Modal(document.getElementById('alertModal'), {
    //     keyboard: false
    // })

    // alertModal.show();
</script>
