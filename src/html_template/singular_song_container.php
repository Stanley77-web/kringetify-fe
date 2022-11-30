<?php
    function echo_ssc() {
        $html = <<<"EOT"
        <div class="singular-song-container">
            <h3>
                Title
            </h3>
            <p>
                Artist
            </p>
            <img alt="" src="../database/storage/images/coverless.jpg" >
        </div>
        EOT;
    
    echo $html;
    }
?>