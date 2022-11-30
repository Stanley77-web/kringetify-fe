const getSong = () => {
  let xhttp = new XMLHttpRequest();
  xhttp.onreadystatechange = function () {
    if (this.readyState == 4 && this.status == 200) {
      let response = JSON.parse(this.responseText);
      console.log(response);
    }
  };
  xhttp.open("GET", "/homepage/getsong.php", true);
  xhttp.send();
}