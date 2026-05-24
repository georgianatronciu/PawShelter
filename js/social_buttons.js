// Cerință: Al doilea script JS separat care controlează butoanele de interacțiune social media din tabel
document.addEventListener("DOMContentLoaded", function () {
    
    // Selectăm toate butoanele de Like
    var likes = document.querySelectorAll(".btn-like");
    likes.forEach(function (btn) {
        btn.addEventListener("click", function () {
            alert("Vă mulțumim! Ați oferit o inimioară acestui animăluț din adăpost.");
            this.innerText = "Apreciat! ❤️";
            this.className = "btn btn-sm btn-success";
            this.disabled = true;
        });
    });

    // Selectăm toate butoanele de Share
    var shares = document.querySelectorAll(".btn-share");
    shares.forEach(function (btn) {
        btn.addEventListener("click", function () {
            var titlu = this.getAttribute("data-title");
            alert("Profilul lui '" + titlu + "' a fost copiat în clipboard pentru distribuire socială!");
        });
    });
    
});