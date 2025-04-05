<?php
// CSS dosyasını dinamik olarak sürüm numarası ekleyerek dahil et
$main_css_version = filemtime('css/main.css');  // Dosyanın son değiştirilme zamanını al
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BİTER|Servis</title>
    <link rel="stylesheet" href="css/main.css?v=<?php echo $main_css_version; ?>">
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>
<style>
@import url('https://fonts.googleapis.com/css2?family=Oswald&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,500;1,700;1,900&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap');
    html{
        overflow: hidden;
    }
    .container{
        border:1px solid rgb(200,200,200);
        border-radius: 7px;
        width: 100%;
        background-color: white;
        padding: 5px;
        padding-right: 15px;
        padding-left: 15px;
    }
    .addcurrentbox {
        position: absolute;
        width: 500px;
        border:1px solid gray;
        z-index: 5;
        border-radius:5px;
        left:calc(50% - 250px);
        right:calc(50% - 250px);
        background-color: rgb(253,253,253);
        top: calc(50% - 160px);
        height: 250px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .integration-mainbox_e-arsiv{
        margin-top:15px;
        border:1px solid rgb(232,232,232);
        border-radius:4px;
        background-color:rgb(252,252,252);
        display:flex;
    }
    .integration-mainbox-photo{
        width:240px;
        height:180px;
        
    }
    .integration-mainbox-description{
        width:calc(100% - 240px);
    }
    .integration-mainbox-description-tittle{
        height:40px;
        width:100%;
        display:flex;
        align-items:center;
        padding-left:20px;
        font-family: "Ubuntu", serif;
        font-weight: 500;
        font-style: normal;
        color: rgb(28,135,186);
    }
    .integration-mainbox-description-altbox{
        height:calc(100% - 40px);
        width:100%;
    }
    .integration-mainbox-description-altbox-text{
        width:100%;
        height:calc(100% - 40px);
    }
    .integration-mainbox-description-altbox-boxes{
        width:100%;
        height:40px;
        display:flex;
        align-items:center;
    }
    .integration-mainbox-description-altbox-buttons{
        width:50%;
        height:40px;
        display:flex;
        align-items:center;
        justify-content:flex-end;
    }
    .integration-mainbox-description-altbox-state{
        width:50%;
        height:40px;
        display:flex;
        align-items:center;
        justify-content:flex-start;
    }
    .integration-mainbox-description-altbox-button{
        border:none;
        background-color:rgb(252,207,40);
        color:white;
        width:120px;
        height:30px;
        cursor:pointer;
    }
    .integration-mainbox-description-altbox-button:hover{
        background-color:rgb(243,201,42);
    }
    #integration-e_arsiv-button{
        margin-right:20px;
    }
    .integration-mainbox-description-altbox-label{
        font-family: "Ubuntu", serif;
        font-weight: 400;
        font-style: normal;
        font-size:17px;
        color:rgb(60,60,60);
    }
    #stateIconcanselSpan{
        border-radius:9px;
        width:18px;
        height:18px;
        display:flex;
        align-items:center;
        justify-content:center;
        padding:0px;
        margin:0px;
        background-color:rgb(250,2,6);
        user-select: none;
    }
    #stateIconcancel{
        color:rgb(245,245,245);
        user-select: none;
        margin-left:3px;
        margin-top:1px;
    }
    #stateIconOk{
        color:green;
        user-select: none;
    }
    #integration-e_arsiv-cancel_button{
        background-color:rgb(230,40,5);
        width:200px;
        margin-right:10px;
    }
    #integration-e_arsiv-cancel_button:hover{
        background-color:rgb(230,80,11);
    }
</style>
<script>
    $(function() {
        var integrationstate;
        $.post('settings.php',{
            state:'lookall',
            table:'integration_e_arsiv'
        },function(data){
            //ntegrationstate = JSON.parse(data);
        }).done(function(){
            $.post('settings.php',{
                state:'integrationstate',
                data:integrationstate
            },function(data){
                if(data == 'true'){
                    $('#stateIconOk').css({display:'block'});
                    $('#stateIconcanselSpan').css({display:'none'});
                    $('#integration-e_arsiv-button').css({display:'none'});
                    $('#integration-e_arsiv-cancel_button').css({display:'block'});
                }else{
                    $('#stateIconOk').css({display:'none'});
                    $('#stateIconcanselSpan').css({display:'block'});
                    $('#integration-e_arsiv-button').css({display:'block'});
                    $('#integration-e_arsiv-cancel_button').css({display:'none'});
                }
            });
        });
        $("#integration-e_arsiv-button").click(function() {
            $(".addcurrentcontainer").css({display: 'block'});
            $("#editbutton").css({display: 'none'});
            $("#log").css({display: 'block'});
        });
        $("#cancel").click(function() {
            $(".addcurrentcontainer").css({display: 'none'});
        });
        $("#currentboxexit").click(function() {
                $(".addcurrentcontainer").css({display: 'none'});
        });
        $('#log').click(function(){
            var user = $('#portaluser').val();
            var password = $('#portalpassword').val();
            var state = false;
            $.post('invoicesettings.php',{
                state:'loginControl',
                user:user,
                password:password
            },function(data){
                if(data == true){
                    state = true;
                }else{
                    alert('BİR HATA İLE KARŞILAŞTIK!!!!!');
                }
            }).done(function(){
                if(state == true){
                    $.post('settings.php',{
                        state:'makeToİntegration',
                        user:user,
                        password:password
                    },function(data){
                    console.log('devam');
                    if(data = true){
                        window.location.reload();
                        }
                    });
                }
            });
            
            
            
        });
        $('#integration-e_arsiv-cancel_button').click(function(){
            $(".deletbigbox").css({display: 'flex'});
        });
        $('#delete_cancel').click(function(){
            $(".deletbigbox").css({display: 'none'});
        });
        $('#delete_ok').click(function(data){
            $.post('settings.php',{
                state:'integrationCancel'
            },function(data){
                if(data == true){
                    window.location.reload();
                }
            });
        });
    });

</script>

<body>
    <div class="container">
        <div class="addcurrentcontainer">
            <div class="addcurrentbox">

                <div class="infoboxtop">
                    <i class="fa-solid fa-rectangle-xmark" id="currentboxexit"></i>
                    <div class="tittle">ALIŞ FATURASI OLUŞTUR</div>
                </div>

                <div class="form">

                    <div class="maininputbox" style='overflow:visible;;align-items:flex-start;'>
                        <div class="inputbox" style='overflow:visible;align-items:flex-start;'>
                                <div>
                                    <label for="portaluser" class="label" style='word-spacing:3px;'>E-Portal Kullanıcı Adı</label>
                                    <input type='text' name="portaluser" id="portaluser" class="input" autocomplete='off'>
                                </div>
                                <ul class='customerlist'>
                                </ul>
                        </div>
                    </div>
                    <div class="maininputbox" style='overflow:visible;align-items:flex-start;'>
                        <div class="inputbox">
                            <label for="portalpassword" class="label">E-Portal Şifresi</label>
                            <input type='text' class='input' id='portalpassword'>
                        </div>
                    </div>

                </div>
                <div class="currentboxbuttons">
                    <button class="currentboxbutton" id="log">ENTEGRE ET</button>
                    <button class="currentboxbutton" id="editbutton" style="display:none">DEĞİŞTİR</button>
                    <button class="currentboxbutton" id="cancel">VAZGEÇ</button>
                </div>
            </div>
            
        </div>
        <div class="integration-mainbox_e-arsiv">
            <div class="integration-mainbox-photo">
                <img src="../constphotos/e-arsiv-fatura-nedir-e-arsiv-fatura-mail-ile-nasil-gonderilir-1200x900.jpeg"width="100%" height="100%">
            </div>
            <div class="integration-mainbox-description">
                <div class="integration-mainbox-description-tittle">
                    E-Arşiv Entegrasyon
                </div>
                <div class="integration-mainbox-description-altbox">
                    <div class="integration-mainbox-description-altbox-text">
                        <p> E-arşiv fatura, kağıt fatura yerine elektronik ortamda oluşturulan ve Gelir İdaresi Başkanlığı'na (GİB) bildirilen faturalardır. Bu entegrasyon sayesinde, oluşturduğunuz e-faturalar otomatik olarak GİB sistemine iletilir ve dijital ortamda arşivlenir. Böylece, faturalarınız hem güvenli bir şekilde muhafaza edilir hem de vergi mevzuatına uygunluğu sağlanmış olur.</p><br>
                    </div>
                    <div class='integration-mainbox-description-altbox-boxes'>
                        <div class="integration-mainbox-description-altbox-state">
                            <label class='integration-mainbox-description-altbox-label'>DURUM:</label><i class="fa-regular fa-circle-check" id='stateIconOk' style='display:none;'></i><span id='stateIconcanselSpan'><i class="fa-solid fa-xmark" id='stateIconcancel'></i></span>
                        </div>
                        <div class="integration-mainbox-description-altbox-buttons">
                            <button class='integration-mainbox-description-altbox-button' id='integration-e_arsiv-button'>ENTEGRE ET</button>
                            <button class='integration-mainbox-description-altbox-button' id='integration-e_arsiv-cancel_button'>ENTEGRASYONU İPTAL ET</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="deletbigbox">
            <div class="deletebox">
                <div class="deletetext">Entegrasyonu İptal Etmek istediğinizden eminmisiniz?</div>
                <div class="deleteconfirm">
                    <button class="delete_buttons" id="delete_ok">EVET</button>
                    <button class="delete_buttons" id="delete_cancel">İPTAL</button>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
