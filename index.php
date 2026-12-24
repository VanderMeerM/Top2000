<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top 2000</title>
    <link rel="stylesheet" href="./styles.css">

</head>
<body>


<?php

/*
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ERROR);
*/

require ('../connect_db.php');

if (date('m') == 12) {
    $current_year = date('Y');
}
else {
    $current_year = date('Y') - 1;
};

$previous_year = $current_year - 1; 

$uniqueYears = "SELECT DISTINCT Jaar from Top2000_$current_year ORDER BY Jaar ASC";
$showYears = mysqli_query($connection, $uniqueYears);
`Jaartal`
?>

<div class="main">

<div class="segment">

<div id="top"></div>

<form action="./" method="post">
  <label for="notering">Ga direct naar een notering</label><br>
  <input type="number" id="notering" min=1 max= 2000 placeholder = '1-2000' name="notering"><br><br>
</form>

<form action="./" method="post">
<label for="title_artist">Zoek op titel / artiest</label><br>
  <input type="text" id="title_artist" name="title_artist"><br><br>
</form>

<form action="./" method="post">

<label for="jaar">Alle noteringen uit een jaar</label><br>
<select name="jaar" onchange="this.form.submit()">
    <option selected disabled>Selecteer jaar</option>
<?php 
while ($row = mysqli_fetch_array($showYears)) {
    echo '<option value=' . $row[0] . '>' . $row[0] . '</option>';
}

echo '
</select>
</form>

</div>
</div>

<div id="current_year"> Top 2000 '. $current_year .' </div>

<form action= "./" method= "post">

  <div class="btn_container">
  <input type="submit" value="Toon gehele lijst" id="all_results" name="all_results"><br><br> 
 <input  type="submit"value="(Op)nieuw in de Top 2000" id="newhits" name="newhits"><br>
</div>
</form>';

?>


<?php 

if (isset($_POST['newhits'])) {
$allHits = "SELECT * from Top2000_$current_year WHERE Notering_ly IS NULL";
}

/*

if (!empty($_POST['notering']) && $_POST['notering'] > 0 && $_POST['notering'] <= 2000 ) {
    $allHits = 'SELECT * from Top2000_' . $current_year .' WHERE Notering= ' . $_POST['notering'];
}
*/

elseif (!empty($_POST['title_artist'])) {
    $title_artist = $_POST['title_artist'];
    $allHits = "SELECT * from Top2000_$current_year WHERE Artiest LIKE '%$title_artist%'";
    $allHits .= " OR Titel LIKE '%$title_artist%' ORDER by Notering ASC";
}

elseif (!empty($_POST['jaar'])) {
    $allHits = 'SELECT * from Top2000_' . $current_year . ' WHERE jaar = ' . $_POST['jaar'] . ' ORDER by Notering ASC';
}

else {
    $allHits = "SELECT * from Top2000_$current_year ORDER by Notering ASC";
}

$showAllHits = mysqli_query($connection, $allHits);

$results = mysqli_num_rows($showAllHits); 

if ($results == 0 ) {
    echo '<i>Geen resultaten gevonden</i>';
}

else {

if ($results > 1 && $results < 2000)  {
    echo '<div id="results">Aantal resultaten: ' . $results . '</div>';
        }

echo '
<div class="table_container">
<table>
<tr>
<th class="width_cell">Nr.</th>';

echo '<th>Titel</th>
<th>Artiest</th>
<th>Jaar</th>
</tr>';

while ($row = mysqli_fetch_assoc($showAllHits)) {
   
  $top_notering = $row['Notering'];
  $notering_last_year = $row['Notering_ly'];
  // titel filteren op '(Albumversie)'...

  $top_title = $row['Titel'];
  $top_artist = $row['Artiest'];
  $top_year = $row['Jaar'];

  if (empty($notering_last_year)) {
     $arrow = '<span style="font-weight:bold"><i> NW</i></span>';
  }

  else if ($top_notering > $notering_last_year) {
    $arrow = '&#8595 '. $top_notering-$notering_last_year . '';
    $arrow = '<span style="color:red">&#8595 '. $top_notering-$notering_last_year . '</span>';

  }
  else if ($top_notering < $notering_last_year) {
   $arrow = '&#8593 '. (($top_notering-$notering_last_year) * -1) . '';
    $arrow = '<span style="color:green">&#8593 '. (($top_notering-$notering_last_year) * -1) . '</span>';
  }
  else {
    $arrow='-';
  }


if ($top_notering == $_POST['notering']) {
    echo '<tr id="sel_num">';

    ?> 
    <script>
    document.getElementById("sel_num").scrollIntoView(true);
    </script>

<?php
} else {
echo '<tr>';
}

echo '
<td>'.$top_notering. '  ' . $arrow . '</td>
<td>'.$top_title. '</td> 
<td>'.$top_artist. '</td> 
<td style="text-align: center;">'.$top_year. '</td> 
<td> <a target="_blank" href="https://www.youtube.com/results?search_query= '. $top_title . '+' .$top_artist. '"><img src="./YouTube.png"></a></td> 
</tr>';


}
}

echo '
</table>
</div>

 <div id="arrow_up">↑</div>
 <div style="margin: 2%;"></div>
    
</body>
</html>';

?>

<script>
 document.getElementById('arrow_up').addEventListener('click', () => {

  document.getElementById('top').scrollIntoView({behavior: 'smooth'});
   
});
</script> 

