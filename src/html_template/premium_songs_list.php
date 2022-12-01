
<?php
function echo_song($i, $song_name, $source)
{
  $html = <<<"EOT"
            <tr id="premium-songs" onclick="changeSong('$song_name', '$source');">
                <th id="song-number-col">$i</th>
                <th id="song-title-col">$song_name</th>
            </tr>
        EOT;
  echo $html;
}