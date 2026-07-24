document.getElementById("search").addEventListener("keyup", function () {

    let search = this.value;

    fetch("search_ajax.php?search=" + encodeURIComponent(search))
        .then(response => response.text())
        .then(data => {
            document.getElementById("results").innerHTML = data;
        });

});