document.addEventListener("DOMContentLoaded", () => {
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    const cartBody = document.getElementById("cartBody");
    const grandTotalEl = document.getElementById("grandTotal");
    const cartContent = document.getElementById("cartContent");

    if (!cartBody || !token) {
        return;
    }

    const formatPrice = (value) => `₹${Math.round(value).toLocaleString("en-IN")}`;

    const updateGrandTotal = () => {
        let grand = 0;
        cartBody.querySelectorAll("tr").forEach((row) => {
            const price = parseFloat(row.dataset.price || "0");
            const qty = parseInt(row.querySelector(".qtyInput")?.value || "0", 10);
            grand += price * qty;
        });

        if (grandTotalEl) {
            grandTotalEl.textContent = Math.round(grand).toLocaleString("en-IN");
        }
    };

    const updateHeaderCartCount = () => {
        const countEl = document.querySelector(".cart-count");
        if (!countEl) return;

        let count = 0;
        cartBody.querySelectorAll("tr").forEach((row) => {
            count += parseInt(row.querySelector(".qtyInput")?.value || "0", 10);
        });
        countEl.textContent = count;
    };

    const renderEmptyStateIfNeeded = () => {
        if (cartBody.querySelectorAll("tr").length > 0) return;

        if (cartContent) {
            cartContent.innerHTML = `
                <div class="cart-empty-state">
                    <i class="bi bi-cart3"></i>
                    <h5>Your cart is empty</h5>
                    <p>Add a few products you like and they will appear here.</p>
                    <a href="/shop" class="btn theme-btn">Browse Products</a>
                </div>
            `;
        }
        updateHeaderCartCount();
    };

    cartBody.querySelectorAll(".qtyInput").forEach((input) => {
        input.addEventListener("change", function () {
            const row = this.closest("tr");
            const id = row?.dataset.id;
            const price = parseFloat(row?.dataset.price || "0");
            const qty = Math.max(1, parseInt(this.value || "1", 10));
            this.value = qty;

            fetch("/cart/update", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": token
                },
                body: JSON.stringify({ id, quantity: qty })
            })
            .then(async (response) => {
                const data = await response.json();
                if (!response.ok || !data.success) throw data;
                return data;
            })
            .then(() => {
                const itemTotalEl = row.querySelector(".itemTotal");
                if (itemTotalEl) {
                    itemTotalEl.textContent = formatPrice(price * qty);
                }
                updateGrandTotal();
                updateHeaderCartCount();
            })
            .catch((error) => {
                if (error.available) {
                    this.value = Math.max(1, parseInt(error.available, 10));
                }
                const itemTotalEl = row.querySelector(".itemTotal");
                if (itemTotalEl) {
                    itemTotalEl.textContent = formatPrice(price * parseInt(this.value || "1", 10));
                }
                updateGrandTotal();
                updateHeaderCartCount();
                window.showSiteToast?.(error.message || "Unable to update quantity.", "error");
            });
        });
    });

    cartBody.querySelectorAll(".removeBtn").forEach((btn) => {
        btn.addEventListener("click", function () {
            const row = this.closest("tr");
            const id = row?.dataset.id;

            fetch("/cart/remove", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": token
                },
                body: JSON.stringify({ id })
            })
            .then((response) => response.json())
            .then(() => {
                row?.remove();
                updateGrandTotal();
                updateHeaderCartCount();
                renderEmptyStateIfNeeded();
            });
        });
    });
});
