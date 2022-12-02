<?php
session_start();

if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] === true) {
  $logged_in = true;
} else {
  $logged_in = false;
}
//at the very begining of your php script.

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../css/global.css">
  <link rel="stylesheet" href="../css/template/header.css">
  <link rel="stylesheet" href="../css/template/navbar.css">
  <link rel="stylesheet" href="../css/main-page-premium.css">
  <title>Spotify - Premium Artists</title>
  <script src="homepage/home.js" defer></script>
</head>

<body onload="handleOnload()">
  <div class=home-page>
    <?php
    include_once ($_SERVER['DOCUMENT_ROOT']) . '/html_template/header.php';
    include_once ($_SERVER['DOCUMENT_ROOT']) . '/html_template/navbar.php';
    echo_header();
    echo_navbar();
    ?>
    <div class=dashboard>
      <h2>Premium Artists</h2>
      <h3 id="loading-msg">Loading..</h3>
      <table id="artist-list">
        </div>
      </table>
    </div>
</body>

</html>

<script>
  var user_id = "<?php print($_SESSION['user_id']); ?>";
  var subscriptions = null;

  function handleOnload() {
    polling();
    
    var xhr = new XMLHttpRequest();
    var xhr2 = new XMLHttpRequest();
    xhr2.open("GET", "http://localhost:3000/api/get-subscriptions?user_id=" + user_id, true);
    xhr.open("GET", "http://localhost:8081/api/get-singers", true);

    xhr.setRequestHeader('Access-Control-Allow-Headers', '*')
    xhr2.setRequestHeader('Access-Control-Allow-Headers', '*')
    
    xhr2.onreadystatechange = function(){
      if (xhr2.status == 200 && xhr2.readyState == 4) {
        subscriptions = JSON.parse(xhr2.responseText).subscription;
        xhr.send();
      }
    }
    
    xhr.onreadystatechange = function() {
        if (xhr.status == 200 && xhr.readyState == 4) {
          handle200Response(JSON.parse(xhr.responseText));
        }
    }
    
    xhr2.send();
    
    
  }

  function handle200Response(response) {
    console.log("Master response: ", response);
    result = response.result;
    document.getElementById("loading-msg").style.display = "none";
    var table = document.getElementById("artist-list");
    var tableheader = document.createElement("tr");
    var titleIndex = document.createElement("th");
    var titleArtist = document.createElement("th");
    var titleStatus = document.createElement("th");
    titleIndex.innerHTML = "#";
    titleArtist.innerHTML = "Artist";
    titleStatus.innerHTML = "Status";
    tableheader.appendChild(titleIndex);
    tableheader.appendChild(titleArtist);
    tableheader.appendChild(titleStatus);
    table.appendChild(tableheader);


    for (var i = 0; i < result.length; i++) {
      var row = table.insertRow(i + 1);
      var index = row.insertCell(0);
      var name = row.insertCell(1);
      var status = row.insertCell(2);
      var div = document.createElement("div");
      var parentDiv = document.createElement("div");
      parentDiv.className ="title-container list-container";
      row.setAttribute("name", "data-row");
      row.className="row-artist";
      switch (getSubscription(result[i].user_id)){
        case "ACCEPTED":
          row.setAttribute("onclick", "window.location.href = '/premium/artist?id=" + 
                                result[i].user_id + 
                                "&name=" + result[i].name + 
                                "&username=" + result[i].username + "'");
          status.innerHTML = "<button id='button-subs'>Subscribed</button>";
          break;
        case "PENDING":
          row.setAttribute("onclick", "subscriptionPending();");
          status.innerHTML = "<button id='other-status'>Pending</button>";
          break;
        case "UNSUBSCRIBED":
          row.setAttribute("onclick", "confirmSubscription(" + result[i].user_id  + ");");
          status.innerHTML = "<button id='button-unsubs'>Unsubscribed</button>";
          status.className = "subscribe";
          break;
        case "REJECTED":
          row.setAttribute("onclick", "subscriptionRejected();");
          status.innerHTML = "<button id='reject-status'>Rejected</button>";
          break;
        default:
          row.setAttribute("onclick", "confirmSubscription(" + result[i].user_id  + ");");
          status.innerHTML = "<button id='button-unsubs'>Unsubscribed</button>";
      }
      index.innerHTML = i + 1;
      index.setAttribute("name", "title-index");
      index.name="title-index";
      name.class="title-container list-container";
      div.className="title-p artist-name-uname";
      div.innerHTML = result[i].username + "</br><span class='song-artist'>" + result[i].name + "</span>";
      name.appendChild(parentDiv.appendChild(div));
    }
  }

  function subscriptionRejected(){
    alert("Your subscription to this artist has been rejected");
  }

  function subscriptionPending(){
    alert("Your subscription to this artist is pending");
  }

  function confirmSubscription(artist_id){
    var value = confirm("You are not subscribed yet. Do you want to subscribe to this artist?");
    if (value) {
      console.log("subscribing to " + artist_id);
      var xhr = new XMLHttpRequest();
      var form_data = new FormData();
      form_data.append("creator-id", artist_id);
      form_data.append("subscriber-id", user_id);
      xhr.open("POST", "http://localhost:3000/api/req-subs", true);
      xhr.onreadystatechange = function() {
        location.reload();
        handleOnLoad();
        }
      }
      xhr.send(form_data);
    }
  

  function getSubscription(creator_id) {
    console.log("Subscriptions: ", subscriptions);
    if (subscriptions != undefined) {
      for (var i = 0; i < subscriptions.length; i++) {
        if (subscriptions[i].creator_id == creator_id) {
          return subscriptions[i].status;
        }
      }
    }
    return "UNSUBSCRIBED";
  } 

  function polling() {
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'http://localhost:3000/api/adj-db', true)
    xhr.onreadystatechange = function (){
        if (xhr.readyState == 4 && xhr.status == 200){
            var response = JSON.parse(xhr.responseText);
            }
        }
        xhr.send();
    }

    setInterval(polling, 5000);
</script>