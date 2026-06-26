</main>
</div>
<script>
document.addEventListener("DOMContentLoaded", function () {
    var logoutLink = document.querySelector("[data-admin-logout]");
    if (!logoutLink) return;

    logoutLink.addEventListener("click", function (event) {
        event.preventDefault();
        if (document.getElementById("adminLogoutModal")) return;

        var modal = document.createElement("div");
        modal.className = "admin-modal";
        modal.id = "adminLogoutModal";
        modal.innerHTML = '<div class="admin-modal__panel" role="dialog" aria-modal="true" aria-labelledby="adminLogoutTitle"><h2 id="adminLogoutTitle">Are you sure you want to logout?</h2><div class="admin-modal__actions"><button type="button" class="btn secondary" data-admin-logout-cancel>Cancel</button><a class="btn danger" href="' + logoutLink.href + '">Logout</a></div></div>';
        document.body.appendChild(modal);

        modal.querySelector("[data-admin-logout-cancel]").addEventListener("click", function () {
            modal.remove();
        });

        modal.addEventListener("click", function (modalEvent) {
            if (modalEvent.target === modal) {
                modal.remove();
            }
        });
    });

    document.addEventListener("keydown", function (event) {
        var modal = document.getElementById("adminLogoutModal");
        if (event.key === "Escape" && modal) {
            modal.remove();
        }
    });
});
</script>
</body>
</html>
