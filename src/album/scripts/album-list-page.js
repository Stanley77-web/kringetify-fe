function buildAlbumContainer(image_path, title, artist, year_release_date, genre, album_id) {
    var html = "<div class='album-container' onclick='clickDetailAlbum(this)'>";
    html += "<input type='hidden' name='song-id' value='" + album_id +"'>"
    html += "<div class='cover-container'>";
    html += "<img id='cover-image' alt='Cover not found' src='"+ image_path + "'>";
    html += "</div>";
    html += "<div class='title-container'>";
    html += "<p id='title'>"+ title + "</p>";
    html += "</div>";
    html += "<div class='album-information-container'>";
    html += "<label class='album-information' id='artist'>" + artist +"</label> ";
    html += "<label class='album-information' id='year-release-date'>" + year_release_date +"</label>, ";
    html += "<label class='album-information' id='genre'>" + genre + "</label>";
    html += "</div>";
    html += "</div>";
    return html;
}

function loadAlbumList(albums) {
    html = "";
    
    for (var i = 0; i < albums.length; i++) {
        var album = albums[i];
        var image_path = "/../database/storage/images/" + album.Image_path;
        var title = album.Judul;
        var artist = album.Penyanyi;
        var year_release_date = new Date(album.Tanggal_terbit).getFullYear();
        var genre = album.Genre;
        var id = album.album_id;
        html += buildAlbumContainer(image_path, title, artist, year_release_date, genre, id);

        if (i == 5 || (i < 5 && i == albums.length-1)) {
            document.getElementsByClassName("row")[0].innerHTML = html;
            html = "";
        } else if (i == 11 || (5 < i && i < 11 && i == albums.length-1)) {
            document.getElementsByClassName("row")[1].innerHTML = html;
            html = "";
        }
    }
}

function handleResponse(response) {
    console.log(response);
    count = response.count;
    pages = Math.ceil(count / 12);
    cur_page = 0;
    albums = response.albums;
    var html = "";
    for (var i = 0; i < pages && i < 5; i++) {
        html += "<button class='page-button' onclick='loadPage(this)' ";
        if (i == 0) {
            html += "id='first-page'";
        } else if (i == 4) {
            html += "id='last-page'";
        }
        html += ">" + (i+1) + "</button>";
    }
    document.getElementsByClassName("pagination")[0].innerHTML = html;  
    loadAlbumList(response.albums);
}

window.onload = function() {
    var xhr = new XMLHttpRequest();
    xhr.open("GET", "/api/albums?page=1&stat=true", true);
    xhr.onload = function() {
        handleResponse(JSON.parse(xhr.responseText));
    }
    xhr.send();
}

function loadPage(e) {
    console.log(e);
    cur_page = e.innerHTML;
    console.log("before :", cur_page);
    if (e.id === "first-page") {
        decrease = Math.min(cur_page-1, 5);
        for (var i = 0; i < 5; i++) {   
            cur_value = document.getElementsByClassName("page-button")[i].innerHTML;
            cur_value = parseInt(cur_value) - decrease;
            document.getElementsByClassName("page-button")[i].innerHTML = cur_value;
        }
    }
    if (e.id === "last-page") {
        increase = Math.min(pages-cur_page, 5);
        for (var i = 0; i < 5; i++) {   
            cur_value = document.getElementsByClassName("page-button")[i].innerHTML;
            cur_value = parseInt(cur_value) + increase;
            document.getElementsByClassName("page-button")[i].innerHTML = cur_value;
        }
    }
    console.log("after :", cur_page);
    var xhr = new XMLHttpRequest();
    console.log("/api/albums?page=" + cur_page + "&stat=true");
    xhr.open("GET", "/api/albums?page=" + cur_page + "&stat=false", true);
    xhr.onload = function() {
        loadAlbumList(JSON.parse(xhr.responseText).albums);
    }
    xhr.send();
}

function clickDetailAlbum(e) {
    var id = e.children[0].value;
    window.location.href = "/detail-album?album_id=" + id;
}