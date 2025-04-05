$(function(){
    // $(".dropdownadressform").click(function(){
    //     $(".formadress").slideToggle(1000); 
    //     $(this).css({border:'none'});
    //     $(this).css({backgroundColor:'rgb(142, 208, 230,0.2)'});
    // });
    $(".newcurrent").click(function(){
        $(".addcurrentcontainer").css({display:'flex'});
    });
    $(".fa-rectangle-xmark").click(function(){
        $(".addcurrentcontainer").css({display:'none'});
    });
    $(".currentboxbutton[data-grup='cancelbutton']").click(function(){
        $(".addcurrentcontainer").css({display:'none'});
    });
}); 
