function mua_sanpham(button){
    var name = button.getAttribute('name');
    var id = button.id;
    $.ajax({ 
    url:'buy_product.php', 
    data: {
        name: name,
        id: id,
    }, 
    type:'GET', 
    dataType:'text', 
    success:function(response){ 
        window.location='buy_product.php';
        window.location='cart.php'; 
    },
    error: function(xhr, status, error) {
        console.log('Có lỗi xảy ra: ' + error);
    }
    })
}