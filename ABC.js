document.getElementById("myform").addEventListener("submit",function(event){
    let Username=document.getElementById("Username").value;
    let Email=document.getElementById("Email").value;
    let Password=document.getElementById("Password").value;
    let PhoneNumber=document.getElementById("Phone Number").value;
    if(Username===""){
        alert("please enter Username");
    }
    else if(Email===""){
        alert("please enter Email");
    }
    else if(Password===""){
        alert("please enter Password");
    }
    else if(PhoneNumber===""){
        alert("please enter PhoneNumber");
    }
    
    else{
        alert("form submitted successful");
    }
});