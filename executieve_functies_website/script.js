document.querySelectorAll(".nav-link").forEach(function (link) {
    link.addEventListener("click", function () {
        link.classList.add("clicked");
    });
});
