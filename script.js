function chargerEspace() {
    fetch("backend.php")
    .then(response => response.json())
    .then(data => {
        let html = "<h2>Mes données</h2>";

        html += "<h3>Projets</h3><ul>";
        data.projets.forEach(p => {
            html += "<li>" + p.titre + "</li>";
        });
        html += "</ul>";

        html += "<h3>Comptes rendus</h3><ul>";
        data.comptes.forEach(c => {
            html += "<li>" + c.contenu + "</li>";
        });
        html += "</ul>";

        html += "<h3>Notifications</h3><ul>";
        data.notifications.forEach(n => {
            html += "<li>" + n.message + "</li>";
        });
        html += "</ul>";

        document.getElementById("resultat").innerHTML = html;
    });
}