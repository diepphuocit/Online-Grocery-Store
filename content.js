function xuly_sanpham(button){
    var name = button.getAttribute('name');
    var id = button.id;
    $.ajax({ 
    url:'delete_product.php', 
    data: {
        name: name,
        id: id,
    }, 
    type:'GET', 
    dataType:'text', 
    success:function(response){ 
        window.location='delete_product.php';
        window.location='Home.php'; 
    },
    error: function(xhr, status, error) {
        console.log('Có lỗi xảy ra: ' + error);
    }
    })
}

function chuyentrang(button){
    var name = button.getAttribute('name');
    console.log(name);
    $.ajax({ 
        url:'move_to_product.php', 
        data: {name: name}, 
        type:'GET', 
        dataType:'text', 
        success:function(response){ 
            window.location="product_info.php"; 
        },
        error: function(xhr, status, error) {
            console.log("Có lỗi xảy ra: " + error);
        }
    })
}

function toggleDescription(button) {
    const parent = button.parentElement;
    const description = button.getAttribute('data-description');

    if (button.textContent === 'Xem chi tiết') {
        // Hiển thị mô tả và thay đổi nút thành "Ẩn"
        parent.innerHTML = `<span>${description}</span> <button class="btn_hide" onclick="toggleDescription(this)" data-description="${description}">Ẩn</button>`;
    } else {
        // Tạo lại nút "Xem chi tiết"
        parent.innerHTML = `Mô tả: <button class="btn_description" onclick="toggleDescription(this)" data-description="${description}">Xem chi tiết</button>`;
    }
}
