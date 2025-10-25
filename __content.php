<header class="header">

    <?php
    $base = $_SESSION['base'];
    //$base = '';
    
    $logo = Get_Logo();
    //var_dump($logo);
    
    $footer = $logo['PieCartaWeb'];
   
    echo "<figure class=\"logo\">";
    if ($logo['Logo'] !== '') {
        echo "<img src=\"../imgCartas/" . $base . "/" . $logo['Logo'] . "\">";
    } else {
        echo "<img src=\"../imgCartas/logo-default.png\">";
    }
    echo "<h2>{$logo['NombreCartaWeb']}</h2>";
    echo "</figure>";
    echo "<figure class=\"background\">";
    if ($logo['Logo'] !== '') {
        echo "<img src=\"../imgCartas/" . $base . "/".$logo['Logo']."\">";
    } else {
        echo "<img src=\"../imgCartas/background.jpg\">";
    }
    echo "</figure>";

    ?>

</header>
<?php

function items($platos)
{
    $base = $_SESSION['base'];
    //$base = '';
    $content = '';
    for ($j = 0; $j < count($platos); $j++) {
        $imgscr = $platos[$j]['ImagenMonitor'];
        //$imgscr = '';

        if ($platos[$j]['TamanioUnico'] == 0) {
            $tam = Get_PlatosTamanios($platos[$j]['idPlato']);

            for ($k = 0; $k < count($tam); $k++) {
                $precioT = Get_PlatoPrecio($platos[$j]['idPlato'], $tam[$k]['idTamanio']);
                
                if (count($precioT) > 0) {
                    $precio = $precioT[0]['Precio'];
                } else {
                    $precio = 0;
                }
                
                $content .= "<div class=\"item\">";

                $content .= "<section class=\"descs-item\">"; 

                $content .= "<span class=\"title\">" . $platos[$j]['Descripcion'] . " - ". $tam[$k]['DescTam']."</span>";

                if ($platos[$j]['descripCarta'] <> '') {
                    $content .= "<p class=\"detalle\">" . $platos[$j]['descripCarta'] . "</p>";
                 }
                $content .= "<span class=\"precio \"> <small class=\"\">$ " . number_format($precio, 2) . "</small></span>";

                $content .= "</section>";

                if ($imgscr <> '') {
                    //$pb = strpos($imgscr, "iconos");
                    //$imgscr = substr($imgscr, $pb);
                    //$imgscr = str_replace('\\', '/', $imgscr);
                    $content .= "<div class=\"imagen-plato\" style=\"background-image:url(../imgCartas/" . $base . "/" . $imgscr . ");\"></div>";
                    //$content .= "<div class=\"imagen-plato\" style=\"background-image:url(../imgCartas/restobarw/cocacola.bmp\");\"></div>";
              
                }
        
     
                $content .= "</div>";
            }
        } else {
             
            $content .= "<div class=\"item\">";

            $content .= "<section class=\"descs-item\">"; 

            $content .= "<span class=\"title\">" . $platos[$j]['Descripcion'] ."</span>";

            if ($platos[$j]['descripCarta'] <> '') {
                $content .= "<p class=\"detalle\">" . $platos[$j]['descripCarta'] . "</p>";
            }
            $content .= "<span class=\"precio \"> <small class=\"\">$ " . number_format($platos[$j]['Precio'], 2) . "</small></span>";

            $content .= "</section>";

            if ($imgscr <> '') {
                //$pb = strpos($imgscr, "iconos");
                //$imgscr = substr($imgscr, $pb);
                //$imgscr = str_replace('\\', '/', $imgscr);
                $content .= "<div class=\"imagen-plato\" style=\"background-image:url(../imgCartas/" . $base . "/" . $imgscr . ");\"></div>";
             //$content .= "<div class=\"imagen-plato\" style=\"background-image:url(../imgCartas/restobarw/cocacola.bmp\");\"></div>";
              
            }
    
 
            $content .= "</div>";

        }
    }

    return $content;
}

$navbarItems = '';
$content = '';
$rubros = Get_Rubros();
for ($i = 1; $i < count($rubros); $i++) {
    $descrip = $rubros[$i]['Descripcion'];
    $idRubro = $rubros[$i]['idRubro'];
    $subr = Get_SubRubros($idRubro);

    // if (count($platos) == 0) continue;

    // Item-NavBar
    $navbarItems .= "<a href=\"#" . $descrip . "\">" . $descrip . "</a>";
    // Fin Item-NavBar

    // Contenido


    // Card de platos para el rubro $descrip
    $content .= "<section class=\"wrapper\" id=\"" . $descrip . "\">";
    // Card Titulo
    $content .= "<header> <h2>" . $descrip . "</h2></header>";
    
    if ($rubros[$i]['ComentWeb'] <> '') {
        $content .= "<p class=\"coment-web\" >" . $rubros[$i]['ComentWeb'] . "</p>";
    }
 
    // Card Body
    $content .= "<div class=\"card\">";
    // SubRubros
    if (count($subr)) {
        for ($k = 0; $k < count($subr); $k++) {
            $content .= "<h2 class=\"subrubro\">" . $subr[$k]['Descripcion'] . "</h2>";
            $platos = Get_Platos($idRubro, $subr[$k]['idSubRubro'], 0);
            $content .= items($platos);
        }
    } else {
        $platos = Get_Platos($cid, $idRubro, 0, 0);
        $content .= items($platos, $cid);
    }


    $content .= "</div>";
    $content .= "</section>";
}
?>

<nav class="navigation">
    <?php echo $navbarItems; ?>
</nav>
<article class="container" id="carta-root">
    <?php echo $content; ?>
</article>