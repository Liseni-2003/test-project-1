function signup(){

    var fn = document.getElementById("fname");
    var ln = document.getElementById("lname");
    var e = document.getElementById("email");
    var pw = document.getElementById("password");
    var u = document.getElementById("username");
    var m = document.getElementById("mobile");
    
    
    var f = new FormData();
    f.append("fname",fn.value);
    f.append("lname",ln.value);
    f.append("email",e.value);
    f.append("password",pw.value);
    f.append("username",u.value);
    f.append("mobile",m.value);


    var r = new XMLHttpRequest();

    r.onreadystatechange = function (){
        if(r.readyState == 4 && r.status == 200){
            var t = r.responseText;

            console.log(t);

            if(t == "success"){

                document.getElementById("msg").innerHTML = t;
                document.getElementById("msg").className = "alert alert-success";
                document.getElementById("msgdiv").className = "d-block";

            }else{

                document.getElementById("msg").innerHTML = t;
                document.getElementById("msgdiv").className = "d-block";
                
            }
            
        }
    }

    r.open("POST","signUpProcess.php",true);
    r.send(f);

}


function signin() {
    var email = document.getElementById("email2");
    var password = document.getElementById("password2");
    var rememberme = document.getElementById("rememberme");

    var f = new FormData();
    f.append("e", email.value);
    f.append("p", password.value);
    f.append("r", rememberme.checked);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            if (t == "success") {
                window.location = "home.php";
            } else {
                alert(t);
            }

        }
    }

    r.open("POST", "signinProcess.php", true);
    r.send(f);
}


function adminlogin() {
    var email = document.getElementById("email2");
    var password = document.getElementById("password2");
    var rememberme = document.getElementById("rememberme");

    var f = new FormData();
    f.append("e", email.value);
    f.append("p", password.value);
    f.append("r", rememberme.checked);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            if (t == "success") {
                window.location = "Dashboard.php";
            } else {
                alert(t);
            }

        }
    }

    r.open("POST", "adminloginProcess.php", true);
    r.send(f);
}

function adminsignUp(){

    var fn = document.getElementById("fname");
    var ln = document.getElementById("lname");
    var e = document.getElementById("email");
    var pw = document.getElementById("password");
    var u = document.getElementById("username");
    var m = document.getElementById("mobile");
    
    
    var f = new FormData();
    f.append("fname",fn.value);
    f.append("lname",ln.value);
    f.append("email",e.value);
    f.append("password",pw.value);
    f.append("username",u.value);
    f.append("mobile",m.value);


    var r = new XMLHttpRequest();

    r.onreadystatechange = function (){
        if(r.readyState == 4 && r.status == 200){
            var t = r.responseText;

            console.log(t);

            if(t == "success"){

                document.getElementById("msg").innerHTML = t;
                document.getElementById("msg").className = "alert alert-success";
                document.getElementById("msgdiv").className = "d-block";

            }else{

                document.getElementById("msg").innerHTML = t;
                document.getElementById("msgdiv").className = "d-block";
                
            }
            
        }
    }

    r.open("POST","adminsignUpProcess.php",true);
    r.send(f);

}

var fp
function forgotPassword(){
    var email = document.getElementById("email2");
  
    var r = new XMLHttpRequest();
  
    r.onreadystatechange = function () {
      if (r.readyState == 4) {
        var t = r.responseText;
        if (t == "Success") {
          alert("verification Code Send to Email. Please Check the Email.");
          var m = document.getElementById("PasswordModel");
          fp = new bootstrap.Modal(m);
          fp.show();
        } else {
          alert(t);
        }
      }
    };
  
    r.open("GET", "forgotPasswordProcess.php?e=" + email.value, true);
    r.send();
}

function showPassword1() {
    var np = document.getElementById("np");
    var npb = document.getElementById("npb");
  
    if (npb.innerHTML == "Show") {
      np.type = "text";
      npb.innerHTML = "Hide";
    } else {
      np.type = "Password";
      npb.innerHTML = "Show";
    }
  }
  
  function showPassword2() {
    var rnp = document.getElementById("rnp");
    var rnpb = document.getElementById("rnpb");
  
    if (rnpb.innerHTML == "Show") {
      rnp.type = "text";
      rnpb.innerHTML = "Hide";
    } else {
      rnp.type = "Password";
      rnpb.innerHTML = "Show";
    }
  }
  
  function showPassword3() {
    var show_text = document.getElementById("p");
    var img_show = document.getElementById("img_show");
    var img_hide = document.getElementById("img_hide");
  
    var show = img_show.classList.toggle("d-none");
    var hide = img_hide.classList.toggle("d-none");
  
    if (hide == false) {
      show_text.type = "text";
      img_hide.className = "bi-eye-slash-fill";
    } else {
      show_text.type = "password";
      img_show.className = "bi-eye-fill";
    }
  }
  
  function resetPassword() {
    var e = document.getElementById("email2");
    var np = document.getElementById("np");
    var rnp = document.getElementById("rnp");
    var vc = document.getElementById("vc");
  
    var form = new FormData();
    form.append("e", e.value);
    form.append("np", np.value);
    form.append("rnp", rnp.value);
    form.append("vc", vc.value);
  
    var r = new XMLHttpRequest();
  
    r.onreadystatechange = function () {
      if (r.readyState == 4) {
        var t = r.responseText;
        if (t == "Success") {
          alert("Password Reset Success");
          window.location.reload();
          bm.hide();
        } else {
          alert(t);
        }
      }
    };
  
    r.open("POST", "resetPassword.php", true);
    r.send(form);
  }

function updateProfile(){
    var fname = document.getElementById("fname");
    var lname = document.getElementById("lname");
    var mobile = document.getElementById("mobile");
    var line1 = document.getElementById("line1");
    var line2 = document.getElementById("line2");
    var province = document.getElementById("province");
    var district = document.getElementById("district");
    var city = document.getElementById("city");
    var pcode = document.getElementById("pcode");

    var f = new FormData();

    f.append("fn",fname.value);
    f.append("ln",lname.value);
    f.append("m",mobile.value);
    f.append("l1",line1.value);
    f.append("l2",line2.value);
    f.append("p",province.value);
    f.append("d",district.value);
    f.append("c",city.value);
    f.append("pc",pcode.value);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function(){
        if(r.readyState == 4){
            var t = r.responseText;
            alert(t);
        }
    }

    r.open("POST","profileProcess.php",true);
    r.send(f);

}

// qty
function check_value(qty) {

    var input = document.getElementById("qty_input");

    if (input.value <= 0) {
        alert("Quantity must be 1 or more");
        input.value = 1;
    } else if (input.value > qty) {
        alert("Insufficient Quantity.");
        input.value = qty;
    }

}

function check_value2(qty) {

    var input = document.getElementById("qty_input");

    if (input.value <= 0) {
        alert("Quantity must be 1 or more");
        input.value = 1;
    }

}

function qty_inc(qty) {

    var input = document.getElementById("qty_input");

    if (input.value < qty) {

        var newValue = parseInt(input.value) + 1;
        input.value = newValue.toString();

    } else {

        // alert("Maximum quantity has achieved");
        input.value = qty;

    }

}

function qty_dec() {

    var input = document.getElementById("qty_input");

    if (input.value > 1) {
        var newValue = parseInt(input.value) - 1;
        input.value = newValue.toString();
    } else {
        // alert("Minimum quantity has achieved");
        input.value = 1;
    }

}
// qty

function buyNow(id){

    var qty = document.getElementById("qty_input").value;


    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            var obj = JSON.parse(t); //

            var mail = obj["mail"];
            var amount = obj["amount"];

            if (t == "1") {
                alert("Please log in or sign up");
                window.location = "index.php";
            } else if (t == "2") {
                alert("Please update your profile first");
                window.location = "profile.php";
            } else {
                // Payment completed. It can be a successful failure.
                payhere.onCompleted = function onCompleted(orderId) {
                    
                    console.log("Payment completed. OrderID:" + orderId);

                    saveInvoice(orderId, id, mail, amount, qty);
                    // Note: validate the payment and show success or failure page to the customer
                };

                // Payment window closed
                payhere.onDismissed = function onDismissed() {
                    // Note: Prompt user to pay again or show an error page
                    console.log("Payment dismissed");
                };

                // Error occurred
                payhere.onError = function onError(error) {
                    // Note: show an error page
                    console.log("Error:" + error);
                };

                // Put the payment variables here
                var payment = {
                    "sandbox": true,
                    "merchant_id": "1222073",    // Replace your Merchant ID
                    "return_url": "http://localhost/project1/singleProductView.php?id" + id,     // Important
                    "cancel_url": "http://localhost/project1/singleProductView.php?id" + id,     // Important
                    "notify_url": "http://sample.com/notify",
                    "order_id": obj["id"],
                    "items": obj["item"],
                    "amount": amount,
                    "currency": "LKR",
                    "first_name": obj["fname"],
                    "last_name": obj["lname"],
                    "email": mail,
                    "hash": obj["hash"],
                    "phone": obj["mobile"],
                    "address": obj["address"],
                    "city": obj["city"],
                    "country": "Sri Lanka",
                    "delivery_address": obj["address"],
                    "delivery_city": obj["city"],
                    "delivery_country": "Sri Lanka",
                    "custom_1": "",
                    "custom_2": ""
                };

                // Show the payhere.js popup, when "PayHere Pay" is clicked
                document.getElementById('buyNow').onclick = function (e) {
                    payhere.startPayment(payment);
                };
            }

        }
    }

    r.open("GET", "buyProcess.php?id=" + id + "&qty=" + qty, true)
    r.send(); //

}

