
function productSavingProcess(){
//      id
// category_id
// name
// description
// qty
// price
// size
// status (in stock
// out stock)

    var categoryValue = document.getElementById("categoryValue");
    var name = document.getElementById("name");
    var description = document.getElementById("description");
    var qty = document.getElementById("qty");
    var price = document.getElementById("price");
    var imageUploader = document.getElementById("imageUploader");

    var f = new FormData();
    f.append("categoryValue", categoryValue.value);
    f.append("name", name.value);
    f.append("description", description.value);
    f.append("qty", qty.value);
    f.append("price", price.value);
    f.append("size", size.value);
    f.append("image", imageUploader.files[0]);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "success") {
                window.location.reload();
            } else {
                alert(t);
            }
        }
    }

    r.open("POST", "productsSaveProcess.php", true);
    r.send(f);
}