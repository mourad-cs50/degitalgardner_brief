//   let textname = document.querySelector("#text-name");
//   let email = document.querySelector("#email");
//   let password = document.querySelector("#password");
//   let confirmpassword = document.querySelector("#confirm-password");
//   let subbtn = document.querySelector("#subbtn");
//   let form = document.querySelector("form");

 
//  subbtn.addEventListener('click' , (Event) => {
//   formfalidation(Event)
//  });
  

//   function formfalidation (e) {
//    e.preventDefault();

//     let isvAlid = true;
//     document.querySelectorAll("input") .forEach((input) => {
//       input.style.border = "1px solid #ccc";
//     });
    
//    let nameRegex = /^[\u0600-\u06FFa-zA-Z\s]{3,}$/;
//     if (!nameRegex.test(textname.value.trim())) {
//        textname.style.border = "2px solid red";
//        isvAlid = false;
//     }

//     let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
//     if (!emailRegex.test(email.value.trim())) {
//        email.style.border = "2px solid red";
//        isvAlid = false;
//     }
    
//     let passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*()_+])[A-Za-z\d!@#$%^&*()_+]{8,}$/;
//     if (!passwordRegex.test(password.value.trim())) {
//        password.style.border = "2px solid red";
//        isvAlid = false;

//        if (password.value == confirmpassword.value && passwordRegex.test(confirmpassword.value)) {
//          alert ('welcom');
//        }

//        else {
//           confirmpassword.style.border = "2px solid red";
//           alert ('password not match');
//        }

//     }

//     form.reset();
//     return isvAlid;

//   };

  