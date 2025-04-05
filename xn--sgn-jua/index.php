<!DOCTYPE html>
<html lang="en">
<link rel="stylesheet" href="css/main.css">
<link rel="stylesheet" href="css/reset.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="../settings/PathClasses.js"></script>

<link rel="icon" href="../İcons/fav_icon.jpg" type="image/x-icon" />
<link rel="shortcut icon" href="../İcons/fav_icon.jpg" type="image/x-icon" />
<style>
@import url('https://fonts.googleapis.com/css2?family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap');
    
    .iframes{
        width: 100%;
        height: calc(100% - 15px);
    }
    .iframes iframe{
        width: 100%;
        height: 100%;
    }
    .main{
        width: 300px;
        display: flex;
        flex-direction: column;
        height:calc(100vh - 50px);
        background-color: rgb(53, 54, 95, 100);
    }
    .mainpagebuttons{
        //margin-left:10px;
        //margin-right:10px;
        //margin-top:10px;
        background-color: rgb(53, 54, 95, 100);
        overflow: hidden;
    }
    .navmainbuttons{
        height: 40px;
        width: 100%;
        border:none;
        background-color: rgb(53, 54, 95, 100);
        cursor: pointer;
        display: flex;
        justify-content: flex-start;
        align-items: center;
        font-size: 14px;
        color:white;
    }
    .navmainbuttons:hover{
        background-color: rgb(255, 183, 0, 100);
    }
    
    .description{
       width: 100%;
       height: calc(100vh - 50px);
       display: flex;
       flex-direction: row;
    }
    body{
        background-color: rgb(253,253,253);
    }
    i[grup-data='icons']{
        color:black;
        margin-right:10px;
        margin-left:5px;
    }#exit{
        padding-right:20px;
        cursor:pointer;
    }
    #exitext{
        color:white;
        font-family: "Ubuntu", serif;
        font-weight: 400;
        font-style: normal;
    }
    #exitext:hover{
        color:rgb(255, 183, 0);
    }
</style>
<script>
    $(function(){
        $(".sourceinput").mouseenter(function() {
            $('.sourceinput').css({
                outline: 'none'});
            });
        $(".sourceinput").focus(function() {
            $(".source").css({
                border: '2px solid rgb(40,40,40)'
            });
        });
        $(".sourceinput").blur(function() {
            $(".source").css({
                border: '1px solid rgb(150,150,150)'
            });
        });
        $("#mainpage").click(function(){
            $("#currentstatus").css({display:'flex'});
            $("#services").css({display:'none'});
            $("#stockmanagement").css({display:'none'});
            $("#expense").css({display:'none'});
            $("#currents").css({display:'none'});
            $("#income_expenditure").css({display:'none'});
            $("#accountmanagement").css({display:'none'});
            $('#staffmanagement').css({display:'none'});
            $('#integration').css({display:'none'});
            $('#cargomanagement').css({display:'none'});
            $('#currentstatus')[0].contentWindow.location.reload();
        
        });
        $("#formsofservices").click(function(){
            $("#currentstatus").css({display:'none'});
            $("#services").css({display:'flex'});
            $("#stockmanagement").css({display:'none'});
            $("#expense").css({display:'none'});
            $("#currents").css({display:'none'});
            $("#income_expenditure").css({display:'none'});
            $("#accountmanagement").css({display:'none'});
            $('#staffmanagement').css({display:'none'});
            $('#integration').css({display:'none'});
            $('#cargomanagement').css({display:'none'});
            $('#services')[0].contentWindow.location.reload();
        });
        $("#stockmanagementbutton").click(function(){
            $("#currentstatus").css({display:'none'});
            $("#services").css({display:'none'});
            $("#stockmanagement").css({display:'flex'});
            $("#expense").css({display:'none'});
            $("#currents").css({display:'none'});
            $("#income_expenditure").css({display:'none'});
            $("#accountmanagement").css({display:'none'});
            $('#staffmanagement').css({display:'none'});
            $('#integration').css({display:'none'});
            $('#cargomanagement').css({display:'none'});
            $('#stockmanagement')[0].contentWindow.location.reload();
        });
        $("#expensebutton").click(function(){
            $("#currentstatus").css({display:'none'});
            $("#services").css({display:'none'});
            $("#stockmanagement").css({display:'none'});
            $("#expense").css({display:'flex'});
            $("#currents").css({display:'none'});
            $("#income_expenditure").css({display:'none'});
            $("#accountmanagement").css({display:'none'});
            $('#staffmanagement').css({display:'none'});
            $('#integration').css({display:'none'});
            $('#cargomanagement').css({display:'none'});
            $('#expense')[0].contentWindow.location.reload();
        });
        $("#currentsbutton").click(function(){
            $("#currentstatus").css({display:'none'});
            $("#services").css({display:'none'});
            $("#stockmanagement").css({display:'none'});
            $("#expense").css({display:'none'});
            $("#currents").css({display:'flex'});
            $("#income_expenditure").css({display:'none'});
            $("#accountmanagement").css({display:'none'});
            $('#staffmanagement').css({display:'none'});
            $('#integration').css({display:'none'});
            $('#cargomanagement').css({display:'none'});
            $('#currents')[0].contentWindow.location.reload();
        });
        $("#income_expenditurebutton").click(function(){
            $("#currentstatus").css({display:'none'});
            $("#services").css({display:'none'});
            $("#stockmanagement").css({display:'none'});
            $("#expense").css({display:'none'});
            $("#currents").css({display:'none'});
            $("#income_expenditure").css({display:'flex'});
            $("#accountmanagement").css({display:'none'});
            $('#staffmanagement').css({display:'none'});
            $('#integration').css({display:'none'});
            $('#cargomanagement').css({display:'none'});
            $('#income_expenditure')[0].contentWindow.location.reload();
        });
        $("#accountmanagementbutton").click(function(){
            $("#currentstatus").css({display:'none'});
            $("#services").css({display:'none'});
            $("#stockmanagement").css({display:'none'});
            $("#expense").css({display:'none'});
            $("#currents").css({display:'none'});
            $("#income_expenditure").css({display:'none'});
            $("#accountmanagement").css({display:'flex'});
            $('#staffmanagement').css({display:'none'});
            $('#integration').css({display:'none'});
            $('#cargomanagement').css({display:'none'});
            $('#accountmanagement')[0].contentWindow.location.reload();
        });
        $("#staffmanagementbutton").click(function(){
            $("#currentstatus").css({display:'none'});
            $("#services").css({display:'none'});
            $("#stockmanagement").css({display:'none'});
            $("#expense").css({display:'none'});
            $("#currents").css({display:'none'});
            $("#income_expenditure").css({display:'none'});
            $("#accountmanagement").css({display:'none'});
            $('#staffmanagement').css({display:'flex'});
            $('#integration').css({display:'none'});
            $('#cargomanagement').css({display:'none'});
            $('#staffmanagement')[0].contentWindow.location.reload();
        });
        $("#integrationbutton").click(function(){
            $("#currentstatus").css({display:'none'});
            $("#services").css({display:'none'});
            $("#stockmanagement").css({display:'none'});
            $("#expense").css({display:'none'});
            $("#currents").css({display:'none'});
            $("#income_expenditure").css({display:'none'});
            $("#accountmanagement").css({display:'none'});
            $('#staffmanagement').css({display:'none'});
            $('#integration').css({display:'flex'});
            $('#cargomanagement').css({display:'none'});
            $('#integration')[0].contentWindow.location.reload();
        });
        $("#cargosbutton").click(function(){
            $("#currentstatus").css({display:'none'});
            $("#services").css({display:'none'});
            $("#stockmanagement").css({display:'none'});
            $("#expense").css({display:'none'});
            $("#currents").css({display:'none'});
            $("#income_expenditure").css({display:'none'});
            $("#accountmanagement").css({display:'none'});
            $('#staffmanagement').css({display:'none'});
            $('#integration').css({display:'none'});
            $('#cargomanagement').css({display:'flex'});
            $('#cargomanagement')[0].contentWindow.location.reload();
        });
        $('#exit').click(function(){
            document.cookie = "email=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/; domain=" + document.domain;
            goToMainİndex();
        });
    });
</script>
<head>
    <meta charset="UTF-8">
    <title>BİTER|Muhasebe</title>
</head>
<body>
   <div class="indexcontainer">
       <div class="nav">
           <div class="logo"><a href="javascript:void(0);" onclick='goToİndex()'>BİTER|<a href="javascript:void(0);" onclick='goToİndex()' id="little">Muhasebe</a></a></div>
           <div id='exit'>
                <a id='exitext'>Çıkış Yap</a>
                <i class="fa-solid fa-door-open" id='exiticon'></i>
           </div>
           
       </div>
       <div class="description">
         <nav class="main">
            <div class="mainpagebuttons">
                <button class="navmainbuttons" id="mainpage"><i class="fa-solid fa-coins" grup-data='icons'></i>GÜNCEL DURUM</button>
                <button class="navmainbuttons" id="currentsbutton"><i class="fa-regular fa-id-card" grup-data='icons'></i>CARİ YÖNETİMİ</button>  
                <button class="navmainbuttons" id="formsofservices"><i class="fa-solid fa-microchip" grup-data='icons'></i>SERVİS FORMLARI</button>
                <button class="navmainbuttons" id="stockmanagementbutton"><i class="fa-solid fa-layer-group" grup-data='icons'></i>STOKLAR</button>
                <button class="navmainbuttons" id="expensebutton"><i class="fa-solid fa-file-invoice" grup-data='icons'></i>SATIŞ YÖNETİMİ</button>
                <button class="navmainbuttons" id="income_expenditurebutton"><i class="fa-solid fa-wallet" grup-data='icons'></i>GELİR GİDER YÖNETİMİ</button>
                <button class="navmainbuttons" id="accountmanagementbutton"><i class="fa-solid fa-square-poll-horizontal"  grup-data='icons'></i>HESAP YÖNETİMİ</button>
                <button class="navmainbuttons" id="staffmanagementbutton"><i class="fa-solid fa-user-tie"  grup-data='icons'></i>PERSONEL YÖNETİMİ</button>
                <button class="navmainbuttons" id="integrationbutton"><i class="fa-solid fa-circle-nodes"  grup-data='icons'></i>ENTEGRASYON İŞLEMLERİ</button>
                <button class="navmainbuttons" id="cargosbutton"><i class="fa-solid fa-truck-ramp-box"  grup-data='icons'></i>KARGO YÖNETİMİ</button>
            </div>
             
         </nav>
         <div class="iframes">
             <iframe src="currentstatusmanagement.php" id="currentstatus" frameborder="0" style="display:none;"></iframe>
             <iframe src="servicesmanagement.php" id="services" frameborder="0"></iframe>
             <iframe src="stockmanagement.php" id="stockmanagement" frameborder="0" style="display:none;"></iframe>
             <iframe src="invoicesmanagement.php" id="expense" frameborder="0" style="display:none;"></iframe>
             <iframe src="currentsmanagement.php" id="currents" frameborder="0" style="display:none;"></iframe>
             <iframe src="income_expendituremanagement.php" id="income_expenditure" frameborder="0" style="display:none;"></iframe>
             <iframe src="accountmanagement.php" id="accountmanagement" frameborder="0" style="display:none;"></iframe>
            <iframe src="staffmanagement.php" id="staffmanagement" frameborder="0" style="display:none;"></iframe>
            <iframe src="integration.php" id="integration" frameborder="0" style="display:none;"></iframe>
            <iframe src="cargomanagement.php" id="cargomanagement" frameborder="0" style="display:none;"></iframe>
         </div>
           
           
           
       </div>
   </div>
</body>
</html