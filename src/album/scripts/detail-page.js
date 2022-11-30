function secondToTime(second) {
    var duration = "";
    if (second/3600 > 1) {
        duration += Math.ceil((second/3600).toString()) + " hour ";
        second = second%3600;
    }
    if (second/60 > 1) {
        duration += Math.ceil((second/60)).toString() + " minutes ";
        second = second%60;
    }
    duration += second.toString() + " seconds";
    return duration;
}

function generateSongContainer(no, judul, penyanyi, duration) {
    var html = "<tr id='table-content'>";
    html += "<td id='tabel-number'>" + no.toString() + ". " + "</td>";
    html += "<td id='table-title'>" + "<p>" + judul + "<br>" + penyanyi + "</td>" + "</p>";  
    html += "<td>" + secondToTime(duration) + "</td>";
    html += "</tr>";
    return html;
}

function handleResponse(response) {
    var admin = response.is_admin;
    console.log(admin);

    if (admin) {
        admin_buttons = document.getElementsByClassName("admin-button");
        for (const admin_button of admin_buttons) {
            admin_button.style.display = "block";
        }
    }
    
    var image_path =  "/../database/storage/images/" + response.album.Image_path;

    document.title = response.album.Judul + " - Kringetify";
    document.getElementById("cover").src = image_path;
    document.getElementById("title").innerHTML = response.album.Judul;

    document.getElementById("artist").innerHTML = response.album.Penyanyi;
    document.getElementById("year-release-date").innerHTML += new Date(response.album.Tanggal_terbit).getFullYear();
    document.getElementById("song-count").innerHTML = response.album.song_count + ",";
    document.getElementById("duration").innerHTML = secondToTime(response.album.Total_duration);
    
    document.getElementById("release-date").innerHTML = response.album.Tanggal_terbit;
}

window.onload = function() {
    var album_id = new URLSearchParams(window.location.search).get("album_id");

    var xhr = new XMLHttpRequest(); 
    xhr.open("GET", "/api/detail-album?album_id="+album_id, true);
    xhr.onload = function() {
        handleResponse(JSON.parse(xhr.responseText));
    }
    xhr.send();
};

function handleEdit(response) {
    if (response.edit_status) {
        alert("Edit album success");
    } else {
        alert("Edit album fail.\n" + response.error_message);
    }
}

function set(edit) {
    var setting = {
        true: ["pointer", "auto", "block"],
        false: ["context-menu", "context-menu", "none"]
    };  
    document.getElementsByClassName("cover-container")[0].style.cursor = setting[edit][0];
    document.getElementById("cover-edit").disabled = !edit;
    var artist = document.getElementById("artist")
    artist.style.cursor = setting[edit][1];
    artist.contentEditable = edit;
    document.getElementById("edit-release-date").style.display = setting[edit][2];
    var title = document.getElementById("title")
    title.style.cursor = setting[edit][1];
    title.contentEditable = edit;
}

document.getElementById("edit").onclick = function() {
    document.getElementById("save").style.display = "block";
    document.getElementById("cancel").style.display = "block";
    document.getElementById("edit").style.display = "none";
    set(true);
}

document.getElementById("save").onclick = function(e) {
    document.getElementById("save").style.display = "none";
    document.getElementById("cancel").style.display = "none";
    document.getElementById("edit").style.display = "block";
    set(false);
    e.preventDefault();
    var form_data = new FormData();
    form_data.append("album-id", new URLSearchParams(window.location.search).get("album_id"));
    form_data.append("album-title", document.getElementById("title").innerHTML);
    form_data.append("album-artist", document.getElementById("artist").innerHTML);
    form_data.append("album-release-date", document.getElementById("release-date").innerHTML);
    form_data.append("album-cover", document.getElementById("cover-edit").files[0]);

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "/api/edit-album", true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState == 4 && xhr.status == 200) {
            handleEdit(JSON.parse(xhr.responseText));
        }
    }
    xhr.send(form_data);

}

document.getElementById("cancel").onclick = function(e) {
    document.getElementById("save").style.display = "none";
    document.getElementById("cancel").style.display = "none";
    document.getElementById("edit").style.display = "block";
    set(false);
}

document.getElementById("cover-edit").onchange = function(e) {
    var reader = new FileReader();
    reader.onload = function(){
      var output = document.getElementById("cover");
      output.src = reader.result;
    };
    reader.readAsDataURL(e.target.files[0]);
}

document.getElementById("edit-release-date").onchange= function(e) {
    document.getElementById("year-release-date").innerHTML = new Date(e.target.value).getFullYear();
    document.getElementById("release-date").innerHTML = e.target.value;
}

document.getElementById("delete").onclick = function(e) {
    let text = "Are you sure to delete this album?";
    if (confirm(text) == true) {
        var album_id = new URLSearchParams(window.location.search).get("album_id");
        var xhr = new XMLHttpRequest();
        xhr.open("DELETE", "/api/delete-album?album_id=" + album_id, true);
        xhr.onreadystatechange = function() {
            if (xhr.readyState == 4 && xhr.status == 200 && JSON.parse(xhr.responseText).delete_status) {
                alert("Album deleted");
                window.location.href = "/";
            }
        }
        xhr.send();
    } 
}

document.getElementById("insert-song").onclick = function(e) {
    window.location.href = "/upload-song?album_id=" + new URLSearchParams(window.location.search).get("album_id");
}

function onclickLagu() {
    var song_idx = event.target.id;
    var song_id = document.getElementsByName("song-id")[song_idx-1].value;
    window.location.href = "/song?id=" + song_id;
}

function onclickDelete() {
    var song_idx = event.target.id;
    var song_detail = document.getElementsByName("song")[song_idx-1].innerHTML;
    [title, artist] = song_detail.split("<br>");

    var text = "Are you sure to delete " + title + "?";
    if (confirm(text) == true) {

        var xhr = new XMLHttpRequest();
        xhr.open("DELETE", "/api/delete-from-album?song-title=" + title + "&song-artist=" + artist, true);
        xhr.onreadystatechange = function() {
            if (xhr.readyState == 4 && xhr.status == 200 && JSON.parse(xhr.responseText).delete_status) {
                alert("Song deleted");
                window.location.href = "/album?album_id=" + new URLSearchParams(window.location.search).get("album_id");
            }
        }
        xhr.send();
    }
}
