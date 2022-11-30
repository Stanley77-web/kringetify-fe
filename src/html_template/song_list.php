<?php
function echo_sl($i, $image_path, $title, $artist, $year, $genre, $song_id)
{
  $html = <<<"EOT"
        <tr name="data-row" onclick="location.href = '../song?id=$song_id';">
          <td name="title-index">$i</td>
          <td>
            <div class="title-container">
              <div class="title-img">
                <img src="$image_path">
              </div>
              <div class="title-p">
                <p>$title</br><span class="song-artist">$artist</span><p>
              </div>
          </td>
          <td>$year</td>
          <td>$genre</td>
        </tr>
        EOT;
  echo $html;
}
