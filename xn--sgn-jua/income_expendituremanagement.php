<?php
// CSS dosyasını dinamik olarak sürüm numarası ekleyerek dahil et
$main_css_version = filemtime('css/main.css');  // Dosyanın son değiştirilme zamanını al
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Biter|Stok Yönetimi</title>
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/main.css?v=<?php echo $main_css_version; ?>">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<script>
    $(function(){
        $('#inbutton').click(function(){
            $("iframe[src='iframes/income_expendituremanagement/come.php']").css({display:'block'});
            $("iframe[src='iframes/income_expendituremanagement/in.php']").css({display:'none'});
            $('#come')[0].contentWindow.location.reload();
        });
        $('#comebutton').click(function(){
            $("iframe[src='iframes/income_expendituremanagement/come.php']").css({display:'none'});
            $("iframe[src='iframes/income_expendituremanagement/in.php']").css({display:'block'});
           $('#in')[0].contentWindow.location.reload();
        });
    });
</script>
<style> 
    *{
        box-sizing:border-box;
        padding: 0px;
        margin: 0px;
        overflow: hidden;
    }
</style>
<body>
<div class="main-container">
    <div class="top-menu">
        <button class="topMenu-buttons" id="inbutton">GİDER</button>
        <button class="topMenu-buttons" id="comebutton">GELİR</button>
    </div>
    <div class="iframesbox">
        <iframe id='come' src='iframes/income_expendituremanagement/come.php' frameborder="0" class='iframe'></iframe>
        <iframe id='in' src='iframes/income_expendituremanagement/in.php' frameborder="0" class='iframe' style="display:none;"></iframe>

        
    </div>
</div>

   
</body>
</html>