<?php
function echo_sa($i, $title, $artist, $duration, $song_id)
{
  $html = <<<"EOT"
        <tr class='table-content'>
        <input type="hidden" name="song-id" value="$song_id">
          <td name='tabel-number' onclick='onclickLagu(this)' id='$i'> 
            $i 
          </td>
          <td> 
            <p name="song" onclick='onclickLagu(this)' id='$i'>$title<br>$artist</p> 
          </td>  
          <td onclick='onclickLagu(this)' id='$i'>$duration</td>
          <td>
            <button class='admin-button' name='button-delete-song' onclick='onclickDelete(this)' id='$i'>
          </td> 
        </tr>
        EOT;
  echo $html;
}
