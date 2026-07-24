document.getElementById("studentForm").addEventListener("submit", function(e){

    let regNo = document.getElementById("reg_number").value.trim();
    let name = document.getElementById("full_name").value.trim();
    let course = document.getElementById("course").value;
    let email = document.getElementById("email").value.trim();
    let phone = document.getElementById("phone").value.trim();

    if(regNo === ""){
        alert("Please enter the registration number.");
        e.preventDefault();
        return;
    }

    if(name === ""){
        alert("Please enter the student's name.");
        e.preventDefault();
        return;
    }

    if(course === ""){
        alert("Please select a course.");
        e.preventDefault();
        return;
    }

    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if(!emailPattern.test(email)){
        alert("Please enter a valid email address.");
        e.preventDefault();
        return;
    }

    let phonePattern = /^[0-9]{10,15}$/;

    if(!phonePattern.test(phone)){
        alert("Please enter a valid phone number.");
        e.preventDefault();
        return;
    }

});