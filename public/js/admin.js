function validateUserForm(){
 
    let name=document.getElementById('name').value.trim();
 
    let email=document.getElementById('email').value.trim();
 
    let password=document.getElementById('password').value.trim();
 
    if(name===""){
 
        alert("Name Required");
 
        return false;

    }
 
    let pattern=/^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
 
    if(!email.match(pattern)){
 
        alert("Invalid Email");
 
        return false;

    }
 
    if(password.length<8){
 
        alert("Password minimum 8 characters");
 
        return false;

    }
 
    return true;

}
 
function toggleVerify(id,status){
 
    fetch(

    '/webtech_project_travel_guide/controllers/AdminController.php',

    {
 
        method:'POST',
 
        headers:{

            'Content-Type':'application/x-www-form-urlencoded'

        },
 
        body:

        `toggle_verify=1&id=${id}&status=${status}`
 
    })
 
    .then(res=>res.json())
 
    .then(data=>{
 
        location.reload();
 
    });

}
 
function approveRequest(id){
 
    fetch(

    '/webtech_project_travel_guide/controllers/AdminController.php',

    {
 
        method:'POST',
 
        headers:{

            'Content-Type':'application/x-www-form-urlencoded'

        },
 
        body:

        `approve_request=1&id=${id}`
 
    })
 
    .then(res=>res.json())
 
    .then(data=>{
 
        alert("Request Approved");
 
        location.reload();
 
    });

}
 
function rejectRequest(id){
 
    fetch(

    '/webtech_project_travel_guide/controllers/AdminController.php',

    {
 
        method:'POST',
 
        headers:{

            'Content-Type':'application/x-www-form-urlencoded'

        },
 
        body:

        `reject_request=1&id=${id}`
 
    })
 
    .then(res=>res.json())
 
    .then(data=>{
 
        alert("Request Rejected");
 
        location.reload();
 
    });

}
 
function deleteComment(id){
 
    fetch(

    '/webtech_project_travel_guide/controllers/AdminController.php',

    {
 
        method:'POST',
 
        headers:{

            'Content-Type':'application/x-www-form-urlencoded'

        },
 
        body:

        `delete_comment=1&id=${id}`
 
    })
 
    .then(res=>res.json())
 
    .then(data=>{
 
        alert("Comment Deleted");
 
        location.reload();
 
    });

}
 