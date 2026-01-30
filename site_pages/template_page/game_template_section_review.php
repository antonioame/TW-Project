<div class="section-review">
    <h2>La valutazione degli utenti</h2>
    <div class="stars">

        <?php 
            $numberRating = $game['rating'];
            $rating = floor($game['rating'] / 10);

            for($i = 1; $i <= 5; $i++) {
                $htmlCode = "<span class=\"star\">\n";

                $currRating = 2*$i;

                if($currRating <= $rating) {
                    $htmlCode = $htmlCode . "<span class=\"fa fa-star-half\" style=\"color:var(--text-light);\"></span>\n" .
                                            "<span class=\"fa fa-star\" style=\"color:var(--text-light);\"></span>\n";
                } elseif($currRating-1 == $rating) {
                    $htmlCode = $htmlCode . "<span class=\"fa fa-star-half\" style=\"color:var(--text-light);\"></span>\n" .
                                            "<span class=\"fa fa-star\"></span>\n";
                } else {
                    $htmlCode = $htmlCode . "<span class=\"fa fa-star-half\"></span>\n" .
                                            "<span class=\"fa fa-star\"></span>\n";
                }

                echo $htmlCode . "</span>\n";
            }                         
        
            echo "<span style=\"color:var(--text-light);\">" . $numberRating . "</span>\n";
        ?>

    </div>
</div>