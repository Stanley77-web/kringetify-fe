function clearInput() {
    document.getElementById("album-title").value = "";
    document.getElementById("album-artist").value = "";
    document.getElementById("album-genre").value = "";
    document.getElementById("album-release-date").value = "";
    document.getElementById("album-cover").value = "";
    document.getElementById("file-upload-text").innerHTML = "Upload An Image";
}

function handleResponse(response) {
    if (response.insert_status) {
        document.getElementById("insert-status-text").style.color = "#3DFF00";
        document.getElementById("insert-status-text").innerHTML = "Insert successful!";
        clearInput();
    } else {
        document.getElementById("insert-status-text").style.color = "#FF0B0B";
        document.getElementById("insert-status-text").innerHTML = response.error_message;
    }
    document.getElementsByClassName("insert-album-status")[0].style.display = 'block';
    setTimeout(function() {
        document.getElementsByClassName("insert-album-status")[0].style.display = 'none';
    }, 10000);
    document.getElementById("insert-album-form").submit.disabled = false;
}

document.getElementById("album-cover").onchange = function() {
    var cover = document.getElementById("album-cover").files[0];
    document.getElementById("file-upload-text").innerHTML = cover.name;
}

document.getElementById("insert-album-form").onsubmit = function(e) {
    document.getElementById("insert-album-form").submit.disabled = true;
    e.preventDefault();
    var form_data = new FormData();
    form_data.append("album-title", document.getElementById("album-title").value);
    form_data.append("album-artist", document.getElementById("album-artist").value);
    form_data.append("album-genre", document.getElementById("album-genre").value);
    form_data.append("album-release-date", document.getElementById("album-release-date").value);
    form_data.append("album-cover", document.getElementById("album-cover").files[0]);
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "/api/insert-album", true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState == 4 && xhr.status == 200) {
            handleResponse(JSON.parse(xhr.responseText));
        }
    }
    xhr.send(form_data);
};