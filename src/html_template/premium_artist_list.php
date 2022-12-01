<?php
function echo_artist($i, $user_id, $username, $user)
{
  $html = <<<"EOT"
        <tr name="data-row">
          <td name="title-index">$i</td>
          <td>
            <div class="title-container list-container">
              <div class="title-p artist-name-uname">
                <p>$username</br><span class="song-artist">$user</span><p>
              </div>
          </td>
          <td>Subscribed</td>
        </tr>
        EOT;
  echo $html;
}
