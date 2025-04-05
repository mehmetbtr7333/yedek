<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Biter|Güncel Durum</title>
    <link rel="stylesheet" href="../../css/reset.css">
    <link rel="stylesheet" href="../../css/main.css?v=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>
<style> 
@import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Noto+Sans:ital,wght@0,100..900;1,100..900&display=swap');
    *{
        box-sizing:border-box;
        padding: 0px;
        margin: 0px;
        overflow: hidden;
    }
    .cash{
        margin-top:50px;
        height:300px;
        width:80%;
        margin-right:auto;
        margin-left:auto;
        display:flex;
        justify-content:space-between;
        align-items:center;
        column-gap:60px;
        padding:30px;
        
    }
    .cashboxes{
        width:100%;
        height:100%;
        border:2px solid gray;
        display:flex;
        justify-content:space-between;
        align-items:center;
        flex-direction:column;
        border-radius:5px;
        background: rgb(252,252,252);
    }
    .cashboxetittles{
        width:100%;
        padding:10px;
        font-family: "Noto Sans", sans-serif;
        font-optical-sizing: auto;
        font-weight: 600;
        font-style: normal;
        font-variation-settings:"wdth" 100;
        background: rgb(245,245,245);
        color:rgb(28, 135, 186);
    }
    .curretncashtext{
        height:100%;
        width:100%;
        display:flex;
        justify-content:center;
        align-items:center;
        color:#e80000;
        font-size:60px;
        font-family: "Bebas Neue", sans-serif;
        font-weight: 400;
        font-style: normal;
        
    }
    #curretncashtext{
        color:#00be1c;
    }
</style>
<body>
<div class="container">
        <div class="cash">
            <div class="cashboxes">
                <div class="cashboxetittles">GÜNCEL KASA</div>
                <div class="curretncashtext" id="curretncashtext">
                    <?php
                        require('../../../conn.php');
                        $sql = "SELECT * FROM come";
                        $insql = "SELECT * FROM inn";
                        $come = $db->query($sql);
                        $in = $db->query($insql);
                        $total = 0;
                        $email = $_COOKIE['email'];
                        foreach($come as $data){
                            if($email == $data['email']){
                                $total = $total - $data['price'];
                            }
                        }
                        foreach($in as $data){
                            if($email == $data['email']){
                                $total = $total + $data['price'];
                            }
                        }
                        echo $total;
                    ?>
                </div> 
            </div>
            <div class="cashboxes">
                <div class="cashboxetittles">BORÇ</div>
                <div class="curretncashtext">100 TL</div>
            </div>
        </div>
</div>
</body>
</html>