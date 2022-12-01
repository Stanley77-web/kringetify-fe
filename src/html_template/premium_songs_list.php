
<?php
function echo_song($i, $song_name, $source)
{
  $html = <<<"EOT"
            <tr id="premium-songs" onclick="changeSong('$song_name', '$source');">
                <td id="song-number-col">$i</th>
                <td id="song-title-col">$song_name</th>
            </tr>
        EOT;
  echo $html;
}