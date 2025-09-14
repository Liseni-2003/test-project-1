document.addEventListener('DOMContentLoaded', function () {
    const cart = document.querySelector('.cart');
    const totalPriceElement = document.getElementById('total-price');

    function updateTotal() {
        let total = 0;
        const items = document.querySelectorAll('.cart-item');
        items.forEach(item => {
            const price = parseFloat(item.querySelector('.item-price').textContent.replace('$', ''));
            const quantity = parseInt(item.querySelector('.item-quantity').value);
            total += price * quantity;
        });
        totalPriceElement.textContent = `$${total.toFixed(2)}`;
    }

    cart.addEventListener('input', function (e) {
        if (e.target.classList.contains('item-quantity')) {
            updateTotal();
        }
    });

    cart.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-item')) {
            e.target.parentElement.remove();
            updateTotal();
        }
    });

    updateTotal();
});

// add to cart
function addToCart(id){
    var r =new XMLHttpRequest();

    r.onreadystatechange = function (){
        if(r.readyState == 4){
            var t = r.responseText;
            alert (t);
        }
    } 

    r.open("GET","addCartProcess.php?id="+id,true);
    r.send();
}

function a(){
    alert ("success");
}

function removeFromCart(id){
    var  r = new XMLHttpRequest();

    r.onreadystatechange = function (){
        if(r.readyState == 4){
            var t = r.responseText;

            if(t == "removed"){
                window.location.reload();
            }else{
                alert (t);
            }
        }
    }

    r.open("GET","removeCartProcess.php?id="+id,true);
    r.send();
}
