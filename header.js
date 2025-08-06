function logout(){
    window.location.href = 'logout.php';
}

function timkiem(event) {
    console.log("Gui");
    event.preventDefault();
    const searchTerm = document.querySelector(".search_bar").value.toLowerCase();
    const items = document.querySelectorAll(".khung .san_pham");
    console.log(items);
    items.forEach(item => {
        const text = item.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            item.style.display = "block";
        } else {
            item.style.display = "none";
        }
    });
}