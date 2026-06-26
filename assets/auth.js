function showClientError(id, message) {
    const box = document.getElementById(id);
    if (!box) return;
    box.textContent = message;
    box.style.display = message ? "block" : "none";
}

function validateRegisterForm() {
    const name = document.getElementById("full_name").value.trim();
    const email = document.getElementById("email").value.trim();
    const phone = document.getElementById("phone").value.trim();
    const role = document.getElementById("role").value;
    const password = document.getElementById("password").value;
    const confirmPassword = document.getElementById("confirm_password").value;

    if (!name || !email || !phone || !role || !password || !confirmPassword) {
        showClientError("registerError", "Please fill in all fields.");
        return false;
    }

    if (!["consumer", "seller"].includes(role)) {
        showClientError("registerError", "Please choose a valid account role.");
        return false;
    }

    if (password.length < 6) {
        showClientError("registerError", "Password must be at least 6 characters.");
        return false;
    }

    if (password !== confirmPassword) {
        showClientError("registerError", "Passwords do not match.");
        return false;
    }

    showClientError("registerError", "");
    return true;
}

function validateLoginForm() {
    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;

    if (!email || !password) {
        showClientError("loginError", "Please enter your email and password.");
        return false;
    }

    showClientError("loginError", "");
    return true;
}

function toggleMenu() {
    const menu = document.getElementById("siteMenu");
    if (menu) menu.classList.toggle("open");
}

function showToast(message, type = "success") {
    let container = document.getElementById("toastContainer");

    if (!container) {
        container = document.createElement("div");
        container.id = "toastContainer";
        container.className = "toast-container";
        document.body.appendChild(container);
    }

    const toast = document.createElement("div");
    toast.className = `toast ${type}`;
    toast.textContent = message;
    container.appendChild(toast);

    window.setTimeout(() => {
        toast.classList.add("leaving");
        window.setTimeout(() => toast.remove(), 250);
    }, 3800);
}

document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll("[data-toast]").forEach((message) => {
        const type = message.classList.contains("error") ? "error" : "success";
        showToast(message.textContent.trim(), type);
        message.hidden = true;
    });

    document.querySelectorAll("form[data-validate-product]").forEach((form) => {
        form.addEventListener("submit", (event) => {
            const price = form.querySelector('input[name="price"]');
            const stock = form.querySelector('input[name="stock_quantity"]');
            const priceValue = Number(price.value);
            const stockValue = Number(stock.value);

            if (!price.value || Number.isNaN(priceValue) || priceValue <= 0) {
                event.preventDefault();
                showToast("Price must be a valid number greater than zero.", "error");
                price.focus();
                return;
            }

            if (!stock.value || Number.isNaN(stockValue) || stockValue < 0 || !Number.isInteger(stockValue)) {
                event.preventDefault();
                showToast("Quantity must be a whole number and cannot be negative.", "error");
                stock.focus();
            }
        });
    });

    const logoutLink = document.querySelector("[data-logout-link]");

    function closeLogoutModal() {
        const logoutModal = document.getElementById("logoutModal");
        if (!logoutModal) return;
        logoutModal.classList.remove("open");
        logoutModal.setAttribute("aria-hidden", "true");
        logoutModal.remove();
    }

    if (!logoutLink) return;

    logoutLink.addEventListener("click", (event) => {
        event.preventDefault();
        if (document.getElementById("logoutModal")) return;

        const logoutModal = document.createElement("div");
        logoutModal.className = "logout-modal open";
        logoutModal.id = "logoutModal";
        logoutModal.setAttribute("aria-hidden", "false");
        logoutModal.innerHTML = `
            <div class="logout-modal__panel" role="dialog" aria-modal="true" aria-labelledby="logoutTitle">
                <h2 id="logoutTitle">Log out?</h2>
                <p>Are you sure you want to log out?</p>
                <div class="logout-modal__actions">
                    <button type="button" class="secondary-button" data-logout-cancel>Cancel</button>
                    <a class="button-link logout-confirm-link" href="${logoutLink.href}">Confirm</a>
                </div>
            </div>
        `;

        document.body.appendChild(logoutModal);
        const cancelButton = logoutModal.querySelector("[data-logout-cancel]");
        logoutModal.classList.add("open");
        cancelButton.focus();

        cancelButton.addEventListener("click", closeLogoutModal);

        logoutModal.addEventListener("click", (modalEvent) => {
            if (modalEvent.target === logoutModal) {
                closeLogoutModal();
            }
        });
    });

    document.addEventListener("keydown", (event) => {
        const logoutModal = document.getElementById("logoutModal");
        if (event.key === "Escape" && logoutModal && logoutModal.classList.contains("open")) {
            closeLogoutModal();
        }
    });
});
