<?php
if (isset($_GET['div'])){
    $div        = $_GET['div'];
    $simplexml  = new SimpleXMLElement('pos.xml', 0, true);
    $xpos       = $simplexml->$div->xpos;
    $div21      = $simplexml->div21->div;

    if ($div21 == "div21"){
        $simplexml->div21->xpos = $simplexml->$div->xpos;
        $simplexml->div21->ypos = $simplexml->$div->ypos;
        $simplexml->div21->div  = $div;
        $simplexml->$div->xpos = "10000";
        $simplexml->$div->ypos = "10000";
    }
    else if ($div21 == $div){
        $simplexml->$div->xpos = $simplexml->div21->xpos;
        $simplexml->$div->ypos = $simplexml->div21->ypos;
        $simplexml->div21->xpos = "10000";
        $simplexml->div21->ypos = "10000";
        $simplexml->div21->div  = "div21";
    }
    else{
        $simplexml->$div21->xpos = $simplexml->$div->xpos;
        $simplexml->$div21->ypos = $simplexml->$div->ypos;
        $simplexml->$div->xpos = $simplexml->div21->xpos;
        $simplexml->$div->ypos = $simplexml->div21->ypos;
        $simplexml->div21->xpos = "10000";
        $simplexml->div21->ypos = "10000";
        $simplexml->div21->div  = "div21";
    }
    $simplexml->asXML('pos.xml');
}

$xml = simplexml_load_file("pos.xml");

$d1x = $xml->div1->xpos;
$d1y = $xml->div1->ypos;
$d1  = $d1x . "px " . $d1y . "px;";

$d2x = $xml->div2->xpos;
$d2y = $xml->div2->ypos;
$d2  = $d2x . "px " . $d2y . "px;";

$d3x = $xml->div3->xpos;
$d3y = $xml->div3->ypos;
$d3  = $d3x . "px " . $d3y . "px;";

$d4x = $xml->div4->xpos;
$d4y = $xml->div4->ypos;
$d4  = $d4x . "px " . $d4y . "px;";

$d5x = $xml->div5->xpos;
$d5y = $xml->div5->ypos;
$d5  = $d5x . "px " . $d5y . "px;";

$d6x = $xml->div6->xpos;
$d6y = $xml->div6->ypos;
$d6  = $d6x . "px " . $d6y . "px;";

$d7x = $xml->div7->xpos;
$d7y = $xml->div7->ypos;
$d7  = $d7x . "px " . $d7y . "px;";

$d8x = $xml->div8->xpos;
$d8y = $xml->div8->ypos;
$d8  = $d8x . "px " . $d8y . "px;";

$d9x = $xml->div9->xpos;
$d9y = $xml->div9->ypos;
$d9  = $d9x . "px " . $d9y . "px;";

$d10x = $xml->div10->xpos;
$d10y = $xml->div10->ypos;
$d10  = $d10x . "px " . $d10y . "px;";

$d11x = $xml->div11->xpos;
$d11y = $xml->div11->ypos;
$d11  = $d11x . "px " . $d11y . "px;";

$d12x = $xml->div12->xpos;
$d12y = $xml->div12->ypos;
$d12  = $d12x . "px " . $d12y . "px;";

$d13x = $xml->div13->xpos;
$d13y = $xml->div13->ypos;
$d13  = $d13x . "px " . $d13y . "px;";

$d14x = $xml->div14->xpos;
$d14y = $xml->div14->ypos;
$d14  = $d14x . "px " . $d14y . "px;";

$d15x = $xml->div15->xpos;
$d15y = $xml->div15->ypos;
$d15  = $d15x . "px " . $d15y . "px;";

$d16x = $xml->div16->xpos;
$d16y = $xml->div16->ypos;
$d16  = $d16x . "px " . $d16y . "px;";

$d17x = $xml->div17->xpos;
$d17y = $xml->div17->ypos;
$d17  = $d17x . "px " . $d17y . "px;";

$d18x = $xml->div18->xpos;
$d18y = $xml->div18->ypos;
$d18  = $d18x . "px " . $d18y . "px;";

$d19x = $xml->div19->xpos;
$d19y = $xml->div19->ypos;
$d19  = $d19x . "px " . $d19y . "px;";

$d20x = $xml->div20->xpos;
$d20y = $xml->div20->ypos;
$d20  = $d20x . "px " . $d20y . "px;";

$d21x = $xml->div21->xpos;
$d21y = $xml->div21->ypos;
$d21  = $d21x . "px " . $d21y . "px;";
?>
<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title></title>
        <style>
            div {margin: 1px; border: 1px solid black; height: 138px; width: 198px; float: left;}
            a{color: aqua; font-size: 36px;}
        </style>
    </head>
    <body>
        <!-- Række 1 -->
        <a href="index.php?div=div1">
            <div style="background-image:url('billede.jpg');background-repeat:no-repeat;background-position:<?php print $d1;?>">1</div>
        </a>
        <a href="index.php?div=div2">
            <div style="background-image:url('billede.jpg');background-repeat:no-repeat;background-position:<?php print $d2;?>">2</div>
        </a>
        <a href="index.php?div=div3">
            <div style="background-image:url('billede.jpg');background-repeat:no-repeat;background-position:<?php print $d3;?>">3</div>
        </a>
        <a href="index.php?div=div4">
            <div style="background-image:url('billede.jpg');background-repeat:no-repeat;background-position:<?php print $d4;?>">4</div>
        </a>
        <a href="index.php?div=div5">
            <div style="background-image:url('billede.jpg');background-repeat:no-repeat;background-position:<?php print $d5;?>">5</div>
        </a>

        <!-- Række 2 -->
        <a href="index.php?div=div6">
            <div style="clear: both; background-image:url('billede.jpg');background-repeat:no-repeat;background-position:<?php print $d6;?>">6</div>
        </a>
        <a href="index.php?div=div7">
            <div style="background-image:url('billede.jpg');background-repeat:no-repeat;background-position:<?php print $d7;?>">7</div>
        </a>
        <a href="index.php?div=div8">
            <div style="background-image:url('billede.jpg');background-repeat:no-repeat;background-position:<?php print $d8;?>">8</div>
        </a>
        <a href="index.php?div=div9">
            <div style="background-image:url('billede.jpg');background-repeat:no-repeat;background-position:<?php print $d9;?>">9</div>
        </a>
        <a href="index.php?div=div10">
            <div style="background-image:url('billede.jpg');background-repeat:no-repeat;background-position:<?php print $d10;?>">10</div>
        </a>

        <!-- Række 3 -->
        <a href="index.php?div=div11">
            <div style="clear: both; background-image:url('billede.jpg');background-repeat:no-repeat;background-position:<?php print $d11;?>">11</div>
        </a>
        <a href="index.php?div=div12">
            <div style="background-image:url('billede.jpg');background-repeat:no-repeat;background-position:<?php print $d12;?>">12</div>
        </a>
        <a href="index.php?div=div13">
            <div style="background-image:url('billede.jpg');background-repeat:no-repeat;background-position:<?php print $d13;?>">13</div>
        </a>
        <a href="index.php?div=div14">
            <div style="background-image:url('billede.jpg');background-repeat:no-repeat;background-position:<?php print $d14;?>">14</div>
        </a>
        <a href="index.php?div=div15">
            <div style="background-image:url('billede.jpg');background-repeat:no-repeat;background-position:<?php print $d15;?>">15</div>
        </a>

        <!-- Række 4 -->
        <a href="index.php?div=div16">
            <div style="clear: both; background-image:url('billede.jpg');background-repeat:no-repeat;background-position:<?php print $d16;?>">16</div>
        </a>
        <a href="index.php?div=div17">
            <div style="background-image:url('billede.jpg');background-repeat:no-repeat;background-position:<?php print $d17;?>">17</div>
        </a>
        <a href="index.php?div=div18">
            <div style="background-image:url('billede.jpg');background-repeat:no-repeat;background-position:<?php print $d18;?>">18</div>
        </a>
        <a href="index.php?div=div19">
            <div style="background-image:url('billede.jpg');background-repeat:no-repeat;background-position:<?php print $d19;?>">19</div>
        </a>
        <a href="index.php?div=div20">
            <div style="background-image:url('billede.jpg');background-repeat:no-repeat;background-position:<?php print $d20;?>">20</div>
        </a>
        <!-- <div style="clear: both; background-image:url('billede.jpg');background-repeat:no-repeat;background-position:<?php print $d21;?>"></div> -->
    </body>
</html>
