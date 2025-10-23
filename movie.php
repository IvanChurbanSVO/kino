<?php $movie = 'text-white'; include 'header.php'?>
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">

<?php
    $file = file_get_contents('films.json');
    $films = json_decode($file);
    foreach($films as $el){
        if($el->type=='film'){
            
        echo "
        <a href='watch.php?id=$el->film'>
        <div class='col'>
          <div style='background-color : rgba(17, 17, 17, 1); height:300px; color:rgba(240, 240, 240);' class='card shadow-sm'>
            <img src = '$el->img' class='bd-placeholder-img card-img-top' width='100%' height='225' xmlns='http://www.w3.org/2000/svg' role='img' aria-label='Placeholder: Эскиз' preserveAspectRatio='xMidYMid slice' focusable='false'><title>Placeholder</title><rect width='100%' height='100%' fill='#55595c'></rect><text x='50%' y='50%' fill='#eceeef' dy='.3em'></text></img>

            <div class='card-body'>
              <p class='card-text'>$el->name</p>
              <div class='d-flex justify-content-between align-items-center'>

              </div>
            </div>
          </div>
        </div>
        </a>
        ";
    }}
?> 
</div>

<?php include 'footer.php'?>