<?php
// CSS dosyasını dinamik olarak sürüm numarası ekleyerek dahil et
$main_css_version = filemtime('../../css/main.css');  // Dosyanın son değiştirilme zamanını al
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../../css/reset.css">
    <link rel="stylesheet" href="../../css/main.css?v=<?php echo $main_css_version; ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<!--    <script src="app.js"></script>-->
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
    .inputbox[data-grup="2"]{
        margin-left: 25px;
    }
    .maininputbox[data-grup="2"]{
        width: 75%;
        justify-content: flex-start;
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
    .addcurrentcontainer{
        display: none;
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
    var editState = false;
    
    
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
        $("#salemoneyunit").val("TL");
        $("#kdvselect").val("");
        $("#salekdv").val("DAHİL");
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
        var servicesname = $("#servicesname").val();
        var barkod = $("#barkod").val();
        var ticket = $("#ticket").val();
        var salekdv = $("#salekdv").val();
        var saleprice = $("#saleprice").val();
        var salemoneyunit = $("#salemoneyunit").val();
        
        if(servicesname == ''){
            $("#servicesname").css({border:'1px solid red'});
        }else{
            $("#servicesname").css({border:'1px solid gray'});
        }
        if(barkod == ''){
            $("#barkod").css({border:'1px solid red'});
        }else{
            $("#barkod").css({border:'1px solid gray'});
        }
        if(saleprice == ''){
            $("#saleprice").css({border:'1px solid red'});
        }else{
            $("#saleprice").css({border:'1px solid gray'});
        }
        
        if(servicesname != '' && barkod != '' && saleprice != ''){
            $.post('../../settings.php',{
                state:'serviceslog',
                servicesname:servicesname,
                barkod:barkod,
                ticket:ticket,
                salekdv:salekdv,
                saleprice:saleprice,
                salemoneyunit:salemoneyunit
            },function(data){
                console.log(data);
                if(data == true){
                    window.location.reload();
                }
            });
        }
        
    });
    $(".table-box tbody").on('click','tr',function(){
        var value = $(this).attr('id');
        if(incomeArray.includes(value)){
            var index = value.indexOf();
            incomeArray.splice(index,1);
            $('#'+value).css({backgroundColor:'rgb(250, 250, 250)'});
        }else{
            incomeArray.push(value);
            $('#'+value).css({backgroundColor:'rgb(240, 240, 240)'});
        }
        var lengt = incomeArray.length;
        if(incomeArray.length == 0){
            $('.altmenu_nav').css({display:'none'});
            $('.alt_menu').css({justifyContent:'flex-start'});
        }else if(incomeArray.length == 1){
            $('.alt_menu').css({justifyContent:'space-between'});
            $('.altmenu_nav').css({display:'flex'});
            $('#edit').css({display:'block'});
        }else{
            $('.alt_menu').css({justifyContent:'space-between'});
            $('.altmenu_nav').css({display:'flex'});
            $('#edit').css({display:'none'});
        }
    });
    $("#delete").click(function(){
        $(".deletbigbox").css({display:'block'});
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
        $(".addcurrentcontainer").css({display:'flex'});
        $("#log").css({display:'none'});
        $("#editbutton").css({display:'block'});
         $.post('../../settings.php',{
                state:'look',
                table:'productsofservices',
                id:incomeArray
            },function(data){
             var jsondata = JSON.parse(data);
             
             var servicesname_old = jsondata[0]['servicesname'];
             var barkod_old = jsondata[0]['barkod'];
             var ticket_old = jsondata[0]['ticket'];
             var salekdv_old = jsondata[0]['salekdv'];
             var saleprice_old = jsondata[0]['saleprice'];
             var salemoneyunit_old = jsondata[0]['salemoneyunit'];
             
             $("#servicesname").val(servicesname_old);
             $("#barkod").val(barkod_old);
             $("#ticket").val(ticket_old);
             $("#salekdv").val(salekdv_old);
             $("#saleprice").val(saleprice_old);
             $("#salemoneyunit").val(salemoneyunit_old);
             
            $(".form input, .form select").on('keyup change',function(){
                     var servicesname = $("#servicesname").val();
                     var barkod = $("#barkod").val();
                     var ticket = $("#ticket").val();
                     var salekdv = $("#salekdv").val();
                     var saleprice = $("#saleprice").val();
                     var salemoneyunit = $("#salemoneyunit").val();
                     
                     if(servicesname != servicesname_old || barkod != barkod_old || ticket != ticket_old || salekdv != salekdv_old || saleprice != saleprice_old || salemoneyunit != salemoneyunit_old){
                        $("#editbutton").css({backgroundColor:'cadetblue',cursor:'pointer'});
                         editState = true;
                     }else{
                         $("#editbutton").css({backgroundColor:'gray',cursor:'default'});
                         editState = false;
                     }
            });
         });

    });
    $("#editbutton").click(function(){
        var servicesname = $("#servicesname").val();
        var barkod = $("#barkod").val();
        var ticket = $("#ticket").val();
        var salekdv = $("#salekdv").val();
        var saleprice = $("#saleprice").val();
        var salemoneyunit = $("#salemoneyunit").val();
        if(editState == true){
            $.post('../../settings.php',{
                state:'incomeChange',
                table:'productsofservices',
                id:incomeArray,
                servicesname:servicesname,
                barkod:barkod,
                ticket:ticket,
                salekdv:salekdv,
                saleprice:saleprice,
                salemoneyunit:salemoneyunit
            },function(data){
                console.log(data);
                if(data == true){
                    location.reload();
                }
            });
        }
    });
});    
</script>
<body>
   <div class="container">
       <div class="addcurrentcontainer">
           <div class="addcurrentbox">
               <div class="infoboxtop">
                   <div class="tittle">HİZMET OLUŞTUR</div>
                   <i class="fa-solid fa-rectangle-xmark" id="currentboxexit"></i>
               </div>
               <div class="form">
                   <div class="formcurrent">
                       <div class="maininputbox">
                           <div class="inputbox">
                                <label for="servicesname" class="label">HİZMET İSMİ</label>
                                <input type="text" class="input" id="servicesname">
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
                           <div class="inputbox">
                               <label for="salemoneyunit" class="label">PARA BİRİMİ</label>
                               <select name="salemoneyunit" id="salemoneyunit" class="input">
                                   <option selected>TL</option>
                                   <option>USD</option>
                                   <option>EURO</option>
                               </select>
                            </div>
                       </div>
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
           <button class="newcurrent">HİZMET OLUŞTUR</button>
           <div class="altmenu_nav">
               <button class="altmenunav_buttons" id="edit">DÜZENLE</button>
               <button class="altmenunav_buttons" id="delete">SİL</button>
           </div>
       </div>
       <div class="table-box">
           <table class='table-main'>
               <thead class='table-row-sticky'>
                    <th class='table-row-th'>HİZMET</th>
                    <th class='table-row-th'>BARKOD</th>
                    <th class='table-row-th'>TARİH</th>
                </thead>
                <tbody class='table-row-scroll'>
                     <?php
                        require_once("../../../conn.php");
                        $user = $_COOKIE['email'];
                        $sql = $db->prepare("SELECT * FROM productsofservices WHERE user = :user order by id desc");
                        $sql->execute(array(':user' => $user));
                        if($sql){
                            $datas = $sql->fetchall(PDO::FETCH_ASSOC);
                            foreach($datas as $data){
                                echo "<tr class='table-tr' id='".$data['id']."'>";
                                    echo "<td class='table-td' id='".$data['servicesname']."'>".$data['servicesname']."</td>";
                                    echo "<td class='table-td' id='".$data['barkod']."'>".$data['barkod']."</td>";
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
   </div>
</body>
</html>