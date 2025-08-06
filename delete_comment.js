function btn_delete(button){
    var name = button.getAttribute('name');
    var id = button.id;
    $.ajax({ 
    url:'delete_comment.php', 
    data: {
        name: name,
        id: id,
    }, 
    type:'GET', 
    dataType:'text', 
    success:function(response){ 
        window.location='delete_comment.php';
        window.location='product_info.php'; 
    },
    error: function(xhr, status, error) {
        console.log('Có lỗi xảy ra: ' + error);
    }
    })
}