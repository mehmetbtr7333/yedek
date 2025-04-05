<?php
// CSS dosyasını dinamik olarak sürüm numarası ekleyerek dahil et
$main_css_version = filemtime('../../css/main.css');  // Dosyanın son değiştirilme zamanını al
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../../css/reset.css">
    <link rel="stylesheet" href="../../css/main.css?v=<?php echo $main_css_version; ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&family=PT+Sans+Narrow:wght@400;700&family=Tomorrow:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Roboto+Condensed:wght@209&display=swap');
    .dropdownadressform{
        margin-top: 10px;
        margin-right: 10px;
        margin-left: 10px;
        padding: 10px;
        border-radius: 6px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: rgb(142, 208, 230,0.2);
        cursor: pointer;
        border:none;
    }
    .dropdownadressform:hover{
        background-color: rgb(142, 208, 230,0.6);
    }
    .inputbox[data-grup='1']{
        max-width: 200px;
        height: 100%;
        padding-top: 12px;
        padding-bottom: 10px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: space-between;
    }
    .checkboxlabel{
        font-size: 17px;
        color: dodgerblue;
        font-family: "Tomorrow", sans-serif;
        letter-spacing: 1px;
        font-weight: 500;
        font-style: normal;
        
    }
    .radiolabel{
        font-size: 12px;
        color: rgb(160,160,160);
    }

    .vergi{
        margin-left: 15px;
        margin-top: 25px;
    }
    .vergilabel{
        letter-spacing: 1px;
        font-size: 13px;
        font-weight: 600;
        color: rgb(110,110,110);
    }
    .doubleinput{
        display: flex;
        border:1px solid gray;
        border-radius: 4px;
    }
    .doubleinput .input{
        border:none;
    }
    .ticketlist{
        width: 100%;
        position:absolute;
        background-color: white;
    }
    .ticketlist li{
        top:-2;
        padding: 4px;
        width: 100%;
        border:1px solid gray;
        border-radius: 1px;
        font-size: 14px;
        font-family: "Montserrat", sans-serif;
        font-weight:510;
        font-style: normal;
    }
    .ticketlist li:hover{
        background-color: rgb(245,245,245);
    }
    .ticketsbox{
        width: 100%;
    }
    #ticketbigbox{
        display: flex;
        align-items: center;
        border:1px solid gray;
        border-radius: 4px;
    }
    .not{
        margin: 3px;
        border-radius: 4px;
        padding: 3px;
        overflow: visible;
        display: flex;
        align-items: center;
        border: 1px solid rgb(235,235,235);
    }
    .ticketinput{
        display: flex;
        flex-shrink: 1;
        width: 100%;
        height: 30px;
        border: none;
        border-radius: 5px;
    }
    .notdelete{
        margin-right: 6px;
        border-radius: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .notdelete:hover{
        background-color: rgb(230,230,230);
    }
    
</style>
<script>
$(function(){
    var ticketArray = [];
    var incomeArray = [];
    var changeState = false;
    var editState = false;
    var deleteState;
    
     function eşitGenişlik() {
        var divGenişlik = $('.inputbox').outerWidth();
        $('.ticketlist').width(divGenişlik);
      }
    $(window).resize(eşitGenişlik);
    $(".dropdownadressform").click(function(){
        $(".formadress").slideToggle(1000); 
        $(this).css({border:'none'});
        $(this).css({backgroundColor:'rgb(142, 208, 230,0.2)'});
        
    });
    $(".newcurrent").click(function(){
        $(".addcurrentcontainer").css({display:'flex'});
        $("#log").css({display:'block'});
        $("#editbutton").css({display:'none'});
        $("#productname").val("");
        $("#barkod").val("");
        $("#ticket").val("");
        $("#origin").val("");
        $("#unit").val("");
        $("#repositıory").val("");
        $("#explanation").val("");
        $("#purchaseprice").val("");
        $("#saleprice").val("");
        $("#purchasemoneyunit").val("");
        $("#salemoneyunit").val("");
        $("#kdvselect").val("");
        $("#salekdv").val("");
        $("#purchasekdv").val("");
        changeState = false;
    });
    $(".fa-rectangle-xmark").click(function(){
        $(".addcurrentcontainer").css({display:'none'});
    });
    $(".currentboxbutton[data-grup='cancelbutton']").click(function(){
        $(".addcurrentcontainer").css({display:'none'});
    });
    $("#ticket").keyup(function(){
        var divGenişlik = $('.inputbox').outerWidth();
        $('.ticketlist').css({display:'block'});
        $('.ticketlist').width(divGenişlik);
        $("#ticketbox").css({border:'1px solid gray'});
        $("#ticketbigbox").css({borderBottomLeftRadius:'0px'});
        $("#ticketbigbox").css({borderBottomRightRadius:'0px'});
        var ticketvalue = $("#ticket").val();
        $.post('../../settings.php',{
            state:'looktickets',
            ticketvalue:ticketvalue
        },function(data){
            var listbox = $("#ticketlist");
            listbox.empty();
            var result = JSON.parse(data);
            if(result.length == 0){
                var list = $("<li></li>").attr('id',ticketvalue).attr('class','newticket').text("YENİ ETİKET("+ticketvalue+")");
                listbox.append(list);
            }else{
                result.forEach(function(data){
                    var list = $("<li></li>").attr('id',data).attr('data-grup','ticketlog').text(data);
                    listbox.append(list); 
                });
            }
            
            });
        });
        $('#ticketlist').on('click','.newticket',function(){
            var ticketvalue = $(this).attr('id');
            $.post('../../settings.php',{
                state:'logticket',
                ticketvalue:ticketvalue
            },function(data){
                if(data == true){
                    $('#ticketlist').css({display:'none'});
                    if(ticketArray.includes(ticketvalue)){
                        
                    }else{
                        var addnewlist = $("<div></div>").attr('class','not').attr('data-grup',ticketvalue).text(ticketvalue);
                        var newlistclose = $("<div></div>").attr('class','notdelete').attr('data-grup',ticketvalue);
                        var icon = $("<i></i>").attr('class','fa-regular fa-circle-xmark');
                        $("#ticketbigbox").prepend(addnewlist);
                        addnewlist.prepend(newlistclose);
                        newlistclose.append(icon);
                        $("#ticket").css({border:'none'});  
                        $(".ticketinput").css({border:'none'});  
                        $("#ticket").val("");
                        $("#ticketbigbox").css({border:'1px solid gray'});  
                        $("#ticketbigbox").css({borderRadius:'5px'});
                        ticketArray.push(ticketvalue);
                    }
                    console.log(ticketArray);
                }
            });
        });
        $("#ticketlist").on('click',"li[data-grup='ticketlog']",function(){
            var ticketvalue = $(this).attr('id');
            $("#ticketlist").css({display:'none'});
            if(ticketArray.includes(ticketvalue)){
                
            }else{
                console.log(ticketvalue)
                console.log(ticketArray.includes(ticketvalue))
                var addnewlist = $("<div></div>").attr('class','not').attr('data-grup',ticketvalue).text(ticketvalue);
                var newlistclose = $("<div></div>").attr('class','notdelete').attr('data-grup',ticketvalue);
                var icon = $("<i></i>").attr('class','fa-regular fa-circle-xmark');
                $("#ticketbigbox").prepend(addnewlist);
                addnewlist.prepend(newlistclose);
                newlistclose.append(icon);            
                $("#ticket").css({border:'none'});  
                $("#ticket").val("");
                $("#ticketbigbox").css({border:'1px solid gray'});  
                $("#ticketbigbox").css({borderRadius:'5px'});
                $(".ticketinput").css({border:'none'});
                ticketArray.push(ticketvalue);
            }
            console.log(ticketArray);
        });
    $("#ticketbigbox").on("click", ".notdelete", function(){
        var deleteItems = $(this).attr('data-grup');
        console.log(deleteItems);
        $(".not[data-grup='" + deleteItems + "']").remove();
        $(".ticketinput").css({border:'none'});
        $(".ticketinput").css({outline:'none'});
        ticketArray = ticketArray.filter(item => item !== deleteItems);
        console.log(ticketArray)
    });

    $("#ticket").focus(function(){
        $(this).css({border:'border:1px solid gray'});
        $(this).css({outline:'none'});
    });
    $(document).on('click', function(event) {
        var target = $(event.target); // Tıklanan element
        // Eğer tıklanan element input alanı veya listeye ait bir element değilse
        if (!target.closest('#ticket, #ticketlist').length) {
            $('#ticket').blur(); // Input alanını blur yap
            $("#ticket").css({border:'none'});
            $('.ticketlist').css({display:'none'});
            $("#ticketbigbox").css({borderRadius:'5px'});
            
    }
    });
    $("#log").click(function(){
        var displayformadress = $(".formadress").css('display');
        var productname = $("#productname").val();
        var barkod = $("#barkod").val();
        var ticket = $("#ticket").val();
        var origin = $("#origin").val();
        var unit = $("#unit").val();
        var repositıory= $("#repositıory").val();
        var explanation = $("#explanation").val();
        var purchaseprice = $("#purchaseprice").val();
        var saleprice= $("#saleprice").val();
        var purchasemoneyunit = $("#purchasemoneyunit").val();
        var salemoneyunit = $("#salemoneyunit").val();
        var kdvselect = $("#kdvselect").val();
        var ötv = $("#ötv").val();
        var öiv = $("#öiv").val();
        var salekdv = $("#salekdv").val();
        var purchasekdv = $("#purchasekdv").val();
        
        if(displayformadress == 'block'){
            
            if(productname == ''){
                $("#productname").css({border:'1px solid red'});
            }else{
                $("#productname").css({border:'1px solid gray'});
            }
            if(barkod == ''){
                $("#barkod").css({border:'1px solid red'});
            }else{
                $("#barkod").css({border:'1px solid gray'});
            }
            if(purchaseprice == ''){
                $("#purchaseprice").css({border:'1px solid red'});
            }else{
                $("#purchaseprice").css({border:'1px solid gray'});
            }
            if(saleprice == ''){
                $("#saleprice").css({border:'1px solid red'});
            }else{
                $("#saleprice").css({border:'1px solid gray'});
            }

        }else{
            if(purchaseprice == '' || saleprice == ''){
                $('.dropdownadressform').css({backgroundColor:'rgb(242, 208, 230,0.6)'});
                $('.dropdownadressform').css({border:'1px solid red'}); 
            }
            
            if(productname == ''){
                $("#productname").css({border:'1px solid red'});
            }else{
                $("#productname").css({border:'1px solid gray'});
            }
            if(barkod == ''){
                $("#barkod").css({border:'1px solid red'});
            }else{
                $("#barkod").css({border:'1px solid gray'});
            }
            if(purchaseprice == ''){
                $("#purchaseprice").css({border:'1px solid red'});
            }else{
                $("#purchaseprice").css({border:'1px solid gray'});
            }
            if(saleprice == ''){
                $("#saleprice").css({border:'1px solid red'});
            }else{
                $("#saleprice").css({border:'1px solid gray'});
            }
        }
        if(productname != '' && barkod != '' && purchaseprice != '' && saleprice != ''){
            console.log('selm');
            $.post('../../settings.php',{
                state:'incomelog',
                productname:productname,
                barkod:barkod,
                ticket:ticket,
                origin:origin,
                unit:unit,
                repositıory:repositıory,
                explanation:explanation,
                purchaseprice:purchaseprice,
                saleprice:saleprice,
                purchasemoneyunit:purchasemoneyunit,
                salemoneyunit:salemoneyunit,
                kdvselect:kdvselect,
                ötv:ötv,
                öiv:öiv,
                salekdv:salekdv,
                purchasekdv:purchasekdv
            },function(data){
                console.log(data);
               if(data == 1){
                   location.reload();
               } 
            });
        }
        
    });
    $("#delete").click(function(){
        console.log('Silme durumu'+deleteState);
        if(deleteState == true){
            $(".deletbigbox").css({display:'block'});
        }else if(deleteState == false){
            $(".deletfalsebigbox").css({display:'block'});
        }
        
    });
    $(".table-box tbody").on('click','tr',function(){
        var value = $(this).attr('id');
        var barkods = [];
        if(incomeArray.includes(value)){
            var index = value.indexOf();
            incomeArray.splice(index,1);
            $('#'+value).css({backgroundColor:'rgb(250, 250, 250)'});
        }else{
            incomeArray.push(value);
            $('#'+value).css({backgroundColor:'rgb(240, 240, 240)'});
        }
        incomeArray.forEach(function(data){
            var data = $('#'+data).children().eq(1).text();
            barkods.push(data);
            console.log(barkods);
        });
        var lengt = incomeArray.length;
        if(incomeArray.length == 0){
            $('.altmenu_nav').css({display:'none'});
            $('.alt_menu').css({justifyContent:'flex-start'});
            $('#delete').css({display:'none'});
        }else if(incomeArray.length == 1){
            $('.alt_menu').css({justifyContent:'space-between'});
            $('.altmenu_nav').css({display:'flex'});
            $('#edit').css({display:'block'});
            $('.altmenu_nav').css({justifyContent:'flex-end'});
            $('#delete').css({display:'block'});
            $('.altmenu_nav').css({justifyContent:'space-between',width:'160px'});
        }else{
            $('.altmenu_nav').css({justifyContent:'flex-end'});
            $('.altmenu_nav').css({display:'flex'});
            $('#edit').css({display:'none'});
            $('#delete').css({display:'block'});
        }
        if(incomeArray.length > 0){
            $.post('../../settings.php',{
                state:'isThereBarkod',
                barkods:barkods
            },function(data){
                deleteState = data;
                console.log(data);
            });
        }
        
    });
    $("#delete_cancel").click(function(){
        $(".deletbigbox").css({display:'none'});
    });
    $("#delete_ok").click(function() {
            $.post('../../settings.php',{
                state:'delete',
                table:'income',
                formlist:incomeArray
            },function(data){
                if(data == true){
                   location.reload(); 
                }
            });
    });
    
    $("#edit").click(function(){
        changeState = true;
        $(".addcurrentcontainer").css({display:'flex'});
        $("#log").css({display:'none'});
        $("#editbutton").css({display:'block'});
         $.post('../../settings.php',{
                state:'look',
                table:'income',
                id:incomeArray
            },function(data){
             var jsondata = JSON.parse(data);
             
             var productname_old = jsondata[0]['productname'];
             var barkod_old = jsondata[0]['barkod'];
             var ticket_old = jsondata[0]['productname'];
             var origin_old = jsondata[0]['origin'];
             var unit_old = jsondata[0]['unit'];
             var repositıory_old = jsondata[0]['productname'];
             var explanation_old = jsondata[0]['explanation'];
             var purchaseprice_old = jsondata[0]['purchaseprice'];
             var saleprice_old = jsondata[0]['saleprice'];
             var purchasemoneyunit_old = jsondata[0]['purchasemoneyunit'];
             var salemoneyunit_old = jsondata[0]['salemoneyunit'];
             var ötv_old = jsondata[0]['ötv'];
             var öiv_old = jsondata[0]['öiv'];
             var kdvselect_old = jsondata[0]['kdvselect'];
             var salekdv_old = jsondata[0]['salekdv'];
             var purchasekdv_old = jsondata[0]['purchasekdv'];
             
             $("#productname").val(productname_old);
             $("#barkod").val(barkod_old);
             $("#ticket").val(ticket_old);
             $("#origin").val(origin_old);
             $("#unit").val(unit_old);
             $("#repositıory").val(repositıory_old);
             $("#explanation").val(explanation_old);
             $("#purchaseprice").val(purchaseprice_old);
             $("#saleprice").val(saleprice_old);
             $("#purchasemoneyunit").val(purchasemoneyunit_old);
             $("#salemoneyunit").val(salemoneyunit_old);
             $("#kdvselect").val(kdvselect_old);
             $("#ötv").val(ötv_old);
             $("#öiv").val(öiv_old);
             $("#salekdv").val(salekdv_old);
             $("#purchasekdv").val(purchasekdv_old);

             
             
            console.log(data);$("#productname").val();
             
            $(".form input, .form select").on('keyup change',function(){
                if(changeState == true){

                     var productname = $("#productname").val();
                     var barkod = $("#barkod").val();
                     var ticket = $("#ticket").val();
                     var origin = $("#origin").val();
                     var unit = $("#unit").val();
                     var repositıory = $("#repositıory").val();
                     var explanation = $("#explanation").val();
                     var purchaseprice = $("#purchaseprice").val();
                     var saleprice = $("#saleprice").val();
                     var purchasemoneyunit = $("#purchasemoneyunit").val();
                     var salemoneyunit = $("#salemoneyunit").val();
                     var kdvselect = $("#kdvselect").val();
                     var ötv = $("#ötv").val();
                     var öiv = $("#öiv").val();
                     var salekdv = $("#salekdv").val();
                     var purchasekdv = $("#purchasekdv").val();
                    
                     if(productname != productname_old || barkod != barkod_old || ticket != ticket_old || origin!=origin_old || unit != unit_old || repositıory!= repositıory_old || explanation != explanation_old || purchaseprice != purchaseprice_old || saleprice != saleprice_old || purchasemoneyunit != purchasemoneyunit_old || salemoneyunit != salemoneyunit_old || kdvselect != kdvselect_old || ötv != ötv_old || öiv != öiv_old|| salekdv != salekdv_old || purchasekdv != purchasekdv_old){
                        $("#editbutton").css({backgroundColor:'cadetblue',cursor:'pointer'});
                         editState = true;
                     }else{
                         $("#editbutton").css({backgroundColor:'gray',cursor:'default'});
                         editState = false;
                     }
                }
            });
         });

    });
    $("#editbutton").click(function(){
        var productname = $("#productname").val();
        var barkod = $("#barkod").val();
        var ticket = $("#ticket").val();
        var origin = $("#origin").val();
        var unit = $("#unit").val();
        var repositıory = $("#repositıory").val();
        var explanation = $("#explanation").val();
        var purchaseprice = $("#purchaseprice").val();
        var saleprice = $("#saleprice").val();
        var purchasemoneyunit = $("#purchasemoneyunit").val();
        var salemoneyunit = $("#salemoneyunit").val();
        var kdvselect = $("#kdvselect").val();
        var ötv = $("#ötv").val();
        var öiv = $("#öiv").val();
        var salekdv = $("#salekdv").val();
        var purchasekdv = $("#purchasekdv").val();
        if(editState == true){
            $.post('../../settings.php',{
                state:'incomeChange',
                table:'income',
                id:incomeArray,
                productname:productname,
                barkod:barkod,
                ticket:ticket,
                origin:origin,
                unit:unit,
                repositıory:repositıory,
                explanation:explanation,
                purchaseprice:purchaseprice,
                saleprice:saleprice,
                purchasemoneyunit:purchasemoneyunit,
                salemoneyunit:salemoneyunit,
                kdvselect:kdvselect,
                ötv:ötv,
                öiv:öiv,
                salekdv:salekdv,
                purchasekdv:purchasekdv
            },function(data){
                console.log(data);
                if(data == true){
                    location.reload();
                }
            });
        }
    });
    $('#delete_false').click(function(){
        $('.deletfalsebigbox').css({display:'none'});
    });
});    
</script>
<body>
   <div class="container">
       <div class="addcurrentcontainer">
           <div class="addcurrentbox">
               <div class="infoboxtop">
                   <i class="fa-solid fa-rectangle-xmark" id="currentboxexit"></i>
                    <div class="tittle">STOK OLUŞTUR</div>
               </div>
               <div class="form">
                   <div class="formcurrent">
                       <div class="maininputbox" style="column-gap:15px;">
                           <div class="inputbox">
                                <label for="productname" class="label">ÜRÜN İSMİ</label>
                                <input type="text" class="input" id="productname">
                           </div>
                           <div class="ticketsbox">
                                <label for="barkod" class="label">BARKOD</label>
                                <input type="text" class="input" id="barkod">
                           </div>
                           <div class="inputbox">
                                <label for="ticket" class="label">ETİKET</label>
                                <div class="ticketbox">
                                    <div id="ticketbigbox">
                                        <input type="text" class="ticketinput" id="ticket" autocomplete="off">
                                    </div>
                                    <ul class="ticketlist" id="ticketlist">
                                    </ul>
                                </div>
                                
                           </div>
                       </div>
                       <div class="maininputbox" style="column-gap:15px;">
                           <div class="inputbox">
                                <label for="origin" class="label">MENŞEİ</label>
                                <input type="text" class="input" id="origin">
                           </div>
                           <div class="inputbox">
                                <label for="unit" class="label">STOK SAKLAMA BİRİMİ</label>
                               <select class="input" id="unit">
                                   <option selected>₺ TL</option>
                                   <option>$ USD</option>
                                   <option>€ EURO</option>
                                   
                               </select>
                           </div>
                           <div class="inputbox">
                                <label for="repository" class="label">DEPO</label>
                                <input type="text" class="input" id="repositıory">
                           </div>
                       </div>
                       <div class="maininputbox">
                           <div class="inputbox">
                               <label for="explanation" class="label">AÇIKLAMA</label>
                               <input type="text" class="input" id="explanation">
                           </div>
                       </div>
                   </div>
                   <div class="dropdownadressform">
                       <a>FİYATLANDIRMA</a>
                       <i class="fa-solid fa-circle-down"></i>
                   </div>
                   <div class="formadress">
                       <div class="maininputbox" >
                           <div class="inputbox">
                                   <label class="label" for="purchasekdv">KDV</label>
                                   <select name="purchasekdv" id="purchasekdv" class="input">
                                       <option selected>DAHİL</option>
                                       <option >HARİÇ</option>
                                   </select>                             
                           </div>
                           <div class="inputbox" >
                               <label for="purchaseprice" class="label">ALIŞ FİYATI</label>
                               <input type="text" class="input" id="purchaseprice">
                           </div>
                           <div class="inputbox">
                               <label for="purchasemoneyunit" class="label">PARA BİRİMİ</label>
                               <select name="purchasemoneyunit" id="purchasemoneyunit" class="input">
                                   <option selected>TL</option>
                                   <option>USD</option>
                                   <option>EURO</option>
                               </select>
                           </div>
                       </div>  
                       <div class="maininputbox">
                           <div class="inputbox">
                                   <label class="label">KDV</label>
                                   <select name="salekdv" id="salekdv" class="input">
                                       <option selected>DAHİL</option>
                                       <option >HARİÇ</option>
                                   </select>              
                           </div>
                           <div class="inputbox">
                               <label for="saleprice" class="label">SATIŞ FİYATI</label>
                               <input type="text" class="input" id="saleprice">
                           </div>
                           <div class="inputbox" >
                               <label for="salemoneyunit" class="label">PARA BİRİMİ</label>
                               <select name="salemoneyunit" id="salemoneyunit" class="input">
                                   <option selected>TL</option>
                                   <option>USD</option>
                                   <option>EURO</option>
                               </select>
                           </div>
                       </div>
                        <div class="vergi">
                            <label class="vergilabel">* VERGİLER</label>
                        </div>
                       
                       <div class="maininputbox">
                           <div class="inputbox">
                               <label for="kdv" class="label">KDV</label>
                                   <select name="kdvselect" id="kdvselect" class="input">
                                       <option selected>KDV %20</option>
                                   </select>
                           </div>
                           <div class="inputbox">
                              
                               <label for="ötv" class="label">ÖTV(%)</label>
                               <input type="text" class="input" id="ötv" maxlength="3">
                           </div>
                           <div class="inputbox">
                               <label for="öiv" class="label">ÖİV(%)</label>
                               <input type="text" class="input" id="öiv" maxlength="3">
                           </div>
                       </div>
                       <div class="note"></div>             
                   </div>
               </div>
               <div class="currentboxbuttons">
                  <button class="currentboxbutton" id="log">KAYDET</button>
                  <button class="currentboxbutton" id="editbutton" style="display:none">DEĞİŞTİR</button>
                  <button class="currentboxbutton" id="cancel" data-grup='cancelbutton'>VAZGEÇ</button>
               </div>
           </div>
       </div>
       <div class="source-box">
           <input type="text" class="source-input" id="source" placeholder="İsim Giriniz">
           <button class="ara">ARA</button>
       </div>
       <div class="alt_menu">
           <button class="newcurrent">Stok Oluştur</button>
           <div class="altmenu_nav">
               <button class="altmenunav_buttons" id="edit">DÜZENLE</button>
               <button class="altmenunav_buttons" id="delete">SİL</button>
           </div>
       </div>
       <div class="table-box">
           <table class='table-main'>
               <thead class='table-row-sticky'>
                    <th class='table-row-th'>ÜRÜN İSMİ</th>
                    <th class='table-row-th'>BARKOD</th>
                    <th class='table-row-th'>ADET</th>
                    <th class='table-row-th'>DEPO</th>
                    <th class='table-row-th'>TEL</th>
                    <th class='table-row-th'>TARİH</th>
                </thead>
                <tbody class='table-row-scroll'>
                    <?php
                        require_once("../../../conn.php");
                        $user = $_COOKIE['email'];
                        $sql = $db->prepare("SELECT * FROM income WHERE user = :user order by id desc");
                        $sql->execute(array(':user' => $user));
                        if($sql){
                            $datas = $sql->fetchall(PDO::FETCH_ASSOC);
                            foreach($datas as $data){
                                echo "<tr class='table-tr'id='".$data['id']."'>";
                                    echo "<td class='table-td' id='".$data['productname']."'>".$data['productname']."</td>";
                                    echo "<td class='table-td' id='".$data['barkod']."'>".$data['barkod']."</td>";
                                    echo "<td class='table-td' id='".$data['barkod']."'>".$data['piece']."</td>";
                                    echo "<td class='table-td' id='".$data['repository']."'>".$data['repository']."</td>";
                                    echo "<td class='table-td' id='".$data['saleprice']."'>".$data['saleprice']."</td>";
                                    echo "<td class='table-td' id='".$data['date']."'>".$data['date']."</td>";
                                echo"</tr>";
                            }
                        }
                        
                        
                    ?>
                </tbody>
           </table>
       </div>
       <div class="deletbigbox">
            <div class="deletebox">
                <div class="deletetext">Servis formunu silmek istediğinizden eminmisiniz?</div>
                <div class="deleteconfirm">
                    <button class="delete_buttons" id="delete_ok">EVET</button>
                    <button class="delete_buttons" id="delete_cancel">İPTAL</button>
                </div>
            </div>
        </div>
        <div class="deletfalsebigbox">
            <div class="deletefalsebox">
                <div class="deletefalsetext">BU STOK İLE YAPILAN GİRİŞ ÇIKIŞ İŞLEMLERİ OLDUĞUNDAN SİLİNEMEZ</div>
                <div class="deletefalseconfirm">
                    <button class="deletefalse_buttons" id="delete_false">OK</button>
                </div>
            </div>
        </div>
   </div>
</body>
</html>