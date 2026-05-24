// Cerință: Script JS separat care desenează text/grafică pe elementul HTML5 Canvas
document.addEventListener("DOMContentLoaded", function () {
    var canvas = document.getElementById("canvasMesaj");
    if (canvas) {
        var ctx = canvas.getContext("2d");
        
        // Desenăm un fundal discret auriu
        ctx.fillStyle = "#FFFDF3";
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        
        // Setăm textul mov conform paletei de culori
        ctx.fillStyle = "#4A154B"; 
        ctx.font = "bold 12px Arial";
        ctx.textAlign = "center";
        ctx.fillText("Fă o fapta bună: Adoptă!", canvas.width / 2, 24);
    }
});