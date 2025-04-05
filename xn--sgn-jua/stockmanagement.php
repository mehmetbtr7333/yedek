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
        $('#productstocksbutton').click(function(){
            $("iframe[src='iframes/stockmanagement/producktstocks.php']").css({display:'block'});
            $("iframe[src='iframes/stockmanagement/productservices.php']").css({display:'none'});
            $("iframe[src='iframes/stockmanagement/stockmovements.php']").css({display:'none'});
            $('#producktstocks')[0].contentWindow.location.reload();
        });
        $('#productservicesbutton').click(function(){
            $("iframe[src='iframes/stockmanagement/producktstocks.php']").css({display:'none'});
            $("iframe[src='iframes/stockmanagement/productservices.php']").css({display:'block'});
            $("iframe[src='iframes/stockmanagement/stockmovements.php']").css({display:'none'});
            $('#productservices')[0].contentWindow.location.reload();
        });
        $('#stockmovementsbutton').click(function(){
            $("iframe[src='iframes/stockmanagement/producktstocks.php']").css({display:'none'});
            $("iframe[src='iframes/stockmanagement/productservices.php']").css({display:'none'});
            $("iframe[src='iframes/stockmanagement/stockmovements.php']").css({display:'block'});
            $('#stockmovements')[0].contentWindow.location.reload();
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
        <button class="topMenu-buttons" id="productstocksbutton">STOKLAR</button>
        <button class="topMenu-buttons" id="productservicesbutton">HİZMETLER</button>
        <button class="topMenu-buttons" id="stockmovementsbutton">STOK HAREKETLERİ</button>
    </div>
    <div class="iframesbox">
        <iframe id='producktstocks' src='iframes/stockmanagement/producktstocks.php' frameborder="0" class='iframe'></iframe>
        <iframe id='productservices' src='iframes/stockmanagement/productservices.php' frameborder="0" class='iframe' style="display:none;"></iframe>
        <iframe id='stockmovements' src='iframes/stockmanagement/stockmovements.php' frameborder="0" class='iframe' style="display:none;"></iframe>
        
    </div>
</div>

   
</body>
</html>