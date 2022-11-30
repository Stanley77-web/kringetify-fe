<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="../css/global.css">
  <link rel="stylesheet" href="../css/home.css">
  <link rel="stylesheet" href="../css/search.css">
  <link rel="stylesheet" href="../css/template/header.css">
  <link rel="stylesheet" href="../css/template/navbar.css">
  <title>Spotify - Search</title>
</head>

<body onload='get_pages("")'>
  <div class=home-page>
    <?php
    include_once ($_SERVER['DOCUMENT_ROOT']) . '/html_template/header.php';
    include_once ($_SERVER['DOCUMENT_ROOT']) . '/html_template/navbar.php';
    echo_header();
    echo_navbar();
    ?>
    <div class=dashboard>
      <h2>Search</h2>
      <input class="search-bar" id="search-bar-id" onkeyup="get_pages(this.value)" type="search" placeholder="What do you want to listen to?">
      <div class="select-button">
        Genre:
        <select class="filter" id="genre-type">
          <option value="">All</option>
          <?php
          include_once ($_SERVER['DOCUMENT_ROOT']) . '/database/database.php';
          $result = $conn->query("SELECT DISTINCT Genre FROM song");
          while ($row = mysqli_fetch_array($result)) {
            echo '<option value="' . $row['Genre'] . '">' . $row['Genre'] . "</option>";
          }
          ?>
        </select>
        Sort:
        <select class="filter" id="sort-type">
          <option value="Judul">Title</option>
          <option value="Tanggal_terbit">Date</option>
        </select>
        <select class="filter" id="order-type">
          <option value="false">ASC</option>
          <option value="true">DESC</option>
        </select>
      </div>
      <table id="song-list">
        <tr>
          <th name="title-index">#</th>
          <th>TITLE</th>
          <th>YEAR</th>
          <th>GENRE</th>
        </tr>
      </table>
      <div class=pagination>
        <button class="page-button" id="prev" onclick="prev_page()">Prev</button>
        <p id="page-number">1</p>
        <button class="page-button" id="next" onclick="next_page()">Next</button>
      </div>
    </div>
</body>


<script type="text/javascript">
  let order_type;
  let genre;
  let sorted_by;
  let table = document.getElementById("song-list");
  let page_number = document.getElementById("page-number");
  let prev = document.getElementById("prev");
  let next = document.getElementById("next");
  let pages_amt = 1;
  let current_page = 1;
  let song_name = document.getElementById("search-bar-id").value;

  const prev_page = () => {
    current_page -= 1;
    search(song_name, current_page);
  }

  const next_page = () => {
    current_page += 1;
    search(song_name, current_page);
  }

  function debounce(func, wait, immediate) {
    var timeout;

    return function executedFunction() {
      var context = this;
      var args = arguments;
      var later = function() {
        timeout = null;
        if (!immediate) func.apply(context, args);
      };
      var callNow = immediate && !timeout;
      clearTimeout(timeout);
      timeout = setTimeout(later, wait);
      if (callNow) func.apply(context, args);
    };
  };

  const get_pages = (song_name) => {
    song_name = document.getElementById("search-bar-id").value;
    order_type = document.getElementById("order-type").value;
    genre = document.getElementById("genre-type").value;
    sorted_by = document.getElementById("sort-type").value;
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
        response = JSON.parse(this.responseText);
        pages_amt = response["pages_amt"]
        search(song_name);
      }
    }
    let url = "api/song-stats?stats=pages"
    if (song_name !== "") {
      url += "&song_name=" + song_name;
    }
    if (genre !== "") {
      url += "&genre=" + genre;
    }
    xhttp.open("GET", url, true);
    xhttp.send();
  }

  const search = debounce((song_name, page = 1) => {
    order_type = document.getElementById("order-type").value;
    genre = document.getElementById("genre-type").value;
    sorted_by = document.getElementById("sort-type").value;
    let xhttp = new XMLHttpRequest();
    while (table.rows.length > 1) {
      table.deleteRow(1);
    }
    let idx = (page - 1) * 12 + 1;
    xhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
        table.style.display = "none";
        let obj = JSON.parse(this.responseText);
        if (Object.keys(obj.songs).length > 0) {
          for (i in obj.songs) {
            let row = table.insertRow(-1);
            let cell1 = row.insertCell(0);
            let cell2 = row.insertCell(1);
            let cell3 = row.insertCell(2);
            let cell4 = row.insertCell(3);
            let date = new Date(obj.songs[i].Tanggal_terbit);
            let year = date.getFullYear();
            console.log(obj.songs[i].song_id);
            row.setAttribute("onclick", "window.location.href = '/song?id=" + obj.songs[i].song_id + "';");
            row.setAttribute("name", "data-row");
            cell1.setAttribute("name", "title-index");
            cell1.innerHTML = idx;
            imagepath = "../database/storage/images/";
            if (obj.songs[i].Image_path == null) {
              imagepath += "coverless.jpg";
            } else {
              imagepath += obj.songs[i].Image_path;
            }
            cell2.innerHTML = "<td><div class='title-container'><div class='title-img'><img src='" + imagepath + "'></div><div class='title-p'><p>" + obj.songs[i].Judul + "</br><span class='song-artist'>" + obj.songs[i].Penyanyi + "</span></p></div></td>";
            cell3.innerHTML = year;
            cell4.innerHTML = obj.songs[i].Genre;
            idx++;

          }
          table.style.display = "";
          if (current_page === 1) {
            prev.style.visibility = "hidden";
          } else {
            prev.style.visibility = "";
          }
          if (current_page === pages_amt) {
            next.style.visibility = "hidden";
          } else {
            next.style.visibility = "";
          }
          page_number.style.visibility = "";
          page_number.innerHTML = current_page;
        } else {
          page_number.style.visibility = "hidden";
          prev.style.visibility = "hidden";
          next.style.visibility = "hidden";
        }
      }
    }
    let url = "api/get-songs?is_desc=" + order_type
    if (song_name !== "") {
      url += "&song_name=" + song_name;
    }
    if (genre !== "") {
      url += "&genre=" + genre;
    }
    if (sorted_by !== "") {
      url += "&sorted_by=" + sorted_by;
    }
    if (page !== "") {
      url += "&page=" + page;
    }
    console.log(url);
    xhttp.open("GET", url, true);
    xhttp.send();
  }, 500);
</script>

</html>