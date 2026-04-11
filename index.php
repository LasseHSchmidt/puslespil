<?php
// Din originale logik til at bytte brikker i pos.xml
if (isset($_GET['div'])){
    $div = $_GET['div'];
    $simplexml = new SimpleXMLElement('pos.xml', 0, true);
    $div21 = (string)$simplexml->div21->div;

    if ($div21 == "div21"){
        $simplexml->div21->xpos = $simplexml->$div->xpos;
        $simplexml->div21->ypos = $simplexml->$div->ypos;
        $simplexml->div21->div  = $div;
        $simplexml->$div->xpos = "10000";
        $simplexml->$div->ypos = "10000";
    } else if ($div21 == $div){
        $simplexml->$div->xpos = $simplexml->div21->xpos;
        $simplexml->$div->ypos = $simplexml->div21->ypos;
        $simplexml->div21->xpos = "10000";
        $simplexml->div21->ypos = "10000";
        $simplexml->div21->div  = "div21";
    } else {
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
?>
<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Puslespil - Statiske Tal</title>
    <style>
        :root {
            --bg-color: #121212;
            --grid-bg: #222;
            --width: 198px;
            --height: 138px;
            --gap: 6px;
        }

        body {
            background-color: var(--bg-color);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        .puzzle-grid {
            display: grid;
            grid-template-columns: repeat(5, var(--width));
            grid-gap: var(--gap);
            background: var(--grid-bg);
            padding: var(--gap);
            border-radius: 12px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.8);
        }

        /* Container for hver celle i gridet */
        .grid-cell {
            width: var(--width);
            height: var(--height);
            position: relative;
            background-color: #000;
            border-radius: 6px;
            overflow: hidden;
        }

        /* Tallet der altid bliver stående */
        .static-number {
            position: absolute;
            bottom: 10px;
            right: 12px;
            font-size: 24px;
            font-weight: 800;
            color: rgba(255, 255, 255, 0.2); /* Meget diskret da det ligger BAG billedet */
            z-index: 1;
        }

        /* Selve brikken med billedet */
        .piece {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('billede.jpg');
            background-repeat: no-repeat;
            z-index: 2; /* Ligger ovenpå tallet */
            transition: all 0.2s ease;
            text-decoration: none;
            display: block;
        }

        /* Tallet ovenpå brikken (hvis du stadig vil have det synligt foran billedet) */
        .piece-label {
            position: absolute;
            top: 8px;
            left: 8px;
            background: rgba(0, 0, 0, 0.4);
            color: #fff;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: bold;
            backdrop-filter: blur(4px);
        }

        .piece:hover {
            filter: brightness(1.2);
            box-shadow: inset 0 0 20px rgba(255,255,255,0.1);
        }

        /* Når en brik er "tom" */
        .empty {
            visibility: hidden; /* Skjuler brikken helt så man kan se det statiske tal bagved */
        }

        .grid-cell:has(.empty) {
            border: 2px dashed #333;
        }

    </style>
</head>
<body>

    <div class="puzzle-grid">
        <?php
        for ($i = 1; $i <= 20; $i++) {
            $divName = "div" . $i;
            $x = (string)$xml->$divName->xpos;
            $y = (string)$xml->$divName->ypos;
            
            $isEmpty = ($x == "10000") ? "empty" : "";
            
            echo "<div class='grid-cell'>";
                // Dette tal bliver altid stående på sin plads i gridet
                echo "<span class='static-number'>$i</span>";
                
                // Selve billed-brikken flytter sig rundt
                echo "<a href='index.php?div=$divName' class='piece $isEmpty' style='background-position: {$x}px {$y}px;'>";
                    echo "<span class='piece-label'>$i</span>";
                echo "</a>";
            echo "</div>";
        }
        ?>
    </div>

</body>
</html>