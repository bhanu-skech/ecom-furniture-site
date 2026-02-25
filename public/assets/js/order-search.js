document.addEventListener("DOMContentLoaded", function () {

    const input = document.getElementById("orderSearch");
    const rows = document.querySelectorAll("#ordersTable tbody tr");

    // ✅ SAFETY CHECK
    if (!input || rows.length === 0) {
        return;
    }

    input.addEventListener("keyup", function () {
        const value = input.value.toLowerCase();

        rows.forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(value)
                ? ""
                : "none";
        });
    });

});

