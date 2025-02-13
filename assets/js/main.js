



 (function(){
     $("#grupo").on('change', function () {
         $("#grupo option:selected").each(function () {
             idb=$(this).val();
             alert(idb);
             $.post("beneficio.php", { idb: idb }, function(data){
                 $("#beneficio").html(data);
             });
         });
    });
 });
