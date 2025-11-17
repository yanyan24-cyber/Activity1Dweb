<?php
$title = "Glue Song";
$artist = "Beabadoobee";
$mood = "sweet";

$verseCount = 2;
$repeatChorus = "2";

$totalChorus = $repeatChorus + 1;
$lineRepeat = "3" * 2;

$nouns = ["love", "glue", "sight", "wait", "kiss", "someone", "me", "you",];
$verbs = ["known", "tangled", "stuck", "forget", "miss", "appeared", "need", "find", "loving", "say", "hiding", "don't"];

$verse1 = [
    "I've never ".$verbs[0]." ".$nouns[5]." like you",
    $verbs[1]." in ".$nouns[0].", ".$verbs[2]." by ".$nouns[7]." from the ".$nouns[1], 
    $verbs[11]. " " .$verbs[3]." to ".$nouns[6]." or else you'll have to ".$verbs[4]." ".$nouns[6],
    "I guess I'm ".$verbs[2]." forever by the ".$nouns[1].", oh, and ".$nouns[7]
];

$verse2 = [
    $nouns[7]." been ".$verbs[10]." in plain ".$nouns[2].", and it appeared, oh I know",
    ucfirst($verbs[8])." you once only feels wrong, I ".$verbs[6]." you",
    "I always knew I'd ".$verbs[7]." you, to be here is worth the ".$nouns[3]." to",
    "I'm not lying when I ".$verbs[9].", \"I've been ".$verbs[2]." by the ".$nouns[1]." onto ".$nouns[7]."\""
];

$chorus = [
    "I've been ".$verbs[2]." by ".$nouns[1],
    "Right onto ".$nouns[7],
    "I've been ".$verbs[2]." by ".$nouns[1],
    "I've never ".$verbs[0],
    "I've never ".$verbs[0]." ".$nouns[5]." like ".$nouns[7],
    "I've never ".$verbs[0],
    "I've never ".$verbs[0]." ".$nouns[5]." like ".$nouns[7]
];
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo $title; ?></title>
<style>
    body {
        font-family: Arial, sans-serif;
        padding: 20px;
        background:rgb(195, 177, 225);
    }

    h1 {
        font-size: 26px;
        margin-bottom: 5px;
    }

    .section {
        border: 1px solid #ddd;
        padding: 15px;
        margin: 15px 0;
        background: rgb(232, 224, 248);
    }

    h2 {
        margin-top: 0;
    }
</style>

</head>

<body>

<h1><?php echo $title . " - " . $artist; ?></h1>
<p>Mood: <?php echo $mood; ?></p>
<p>Chorus repeats (with type juggling): <?php echo $totalChorus; ?></p>
<p>Line repeat value: <?php echo $lineRepeat; ?></p>

<div class="section">
<h2>Verse 1</h2>
<?php
foreach ($verse1 as $line) {
    echo "<p>$line</p>";
}
?>
</div>

<div class="section">
<h2>Verse 2</h2>
<?php
foreach ($verse2 as $line) {
    echo "<p>$line</p>";
}
?>
</div>

<div class="section">
<h2>Chorus</h2>
<?php
for ($i = 0; $i < $totalChorus; $i++) {
    foreach ($chorus as $c) {
        echo "<p>$c</p>";
    }
    echo "<br>";
}
?>
</div>

</body>
</html>
