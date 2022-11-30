<?php
function echo_ul($i, $username, $email)
{
  $html = <<<"EOT"
        <tr name="data-row">
          <td name="title-index">$i</td>
          <td>$username</td>
          <td>$email</td>
        </tr>
        EOT;
  echo $html;
}
