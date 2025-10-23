<?php $tv = 'text-white'; include 'header.php'?>
<form method="post" action="addfilm.php">
    <input name="type" placeholder="тип фильма"/>
    <input name="name" placeholder="название"/>
    <input name="img" placeholder="ссылка на обложку"/>
    <input name="film" placeholder="ссылка на фильм"/>
    <button type="submit">send</button>
</form>
<?php include 'footer.php'?>