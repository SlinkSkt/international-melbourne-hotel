document.addEventListener("DOMContentLoaded", () => {
    const pageSelector = document.getElementById("pageSelector");

    // Event listener to detect selection change and redirect
    pageSelector.addEventListener("change", () => {
        const selectedValue = pageSelector.value;
        selectedValue && (window.location.href = selectedValue);
    });
});

