document.addEventListener("DOMContentLoaded", function() {

    const exploreBtn = document.getElementById("explore-btn");
    const menuSection = document.getElementById("menu-section");

    exploreBtn.addEventListener("click", function() {
        menuSection.scrollIntoView({ behavior: "smooth" });
    });

    const modal = document.getElementById("order-modal");
    const modalMessage = document.getElementById("modal-message");
    const closeBtn = document.querySelector(".close-btn");
    const buyButtons = document.querySelectorAll(".buy-btn");

   
    buyButtons.forEach(button => {
        button.addEventListener("click", function() {
            const dishName = this.getAttribute("data-name");
            modalMessage.innerHTML = `Your order for <strong>${dishName}</strong> has been successfully placed! 🛵`;
            modal.style.display = "flex";
        });
    });

    // model ko close karne ke liye X se ya modal ke bahar click karne par
    closeBtn.addEventListener("click", function() {
        modal.style.display = "none";
    });
    window.addEventListener("click", function(event) {
        if (event.target === modal) {
            modal.style.display = "none";
        }
    });
});