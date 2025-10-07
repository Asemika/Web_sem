// Wait for the DOM to be fully loaded before executing the script
document.addEventListener("DOMContentLoaded", function () {
    const categorySelect = document.getElementById("category");
    categorySelect.addEventListener("change", function () {
        
        const selectedCategory = this.value;

        // Redirect the user to the events page with the selected category and page number as query parameters
        window.location.href = `events.php?page=1&category=${selectedCategory}`;
    });
});
